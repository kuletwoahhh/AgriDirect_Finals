<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActivityHistory;
use App\Models\CartItem;
use App\Models\ChatMessage;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private const CART_TABS = ['paid', 'toPay', 'toReceive', 'delivered', 'history'];
    private const ACCOUNT_TABS = ['account', 'payment', 'support', 'chat', 'help', 'history'];

    public function landing(): View
    {
        $bestSellers = Product::query()->latest('harvested_at')->take(4)->get();

        return view('landingPage', ['bestSellers' => $bestSellers]);
    }

    public function home(): View
    {
        $bestSellers = Product::query()->latest('harvested_at')->take(4)->get();
        $bestOffers = Product::query()->orderBy('price_per_kilo')->take(6)->get();

        return view('home', [
            'bestSellers' => $bestSellers,
            'bestOffers' => $bestOffers,
        ]);
    }

    public function login(): View
    {
        return view('login');
    }

    public function signup(): View
    {
        return view('signup');
    }

    public function products(): View
    {
        // Get all products, ordered by newest first
        $products = Product::query()
            ->orderByDesc('created_at')
            ->orderByDesc('harvested_at')
            ->get();

        return view('products', [
            'products' => $products,
        ]);
    }

    public function showProduct(Product $product): View
    {
        return view('productDetails', ['product' => $product]);
    }

    public function cart(): View
    {
        return $this->renderCartTab('paid');
    }

    public function showPaid(): View
    {
        return $this->renderCartTab('paid');
    }

    public function showToPay(): View
    {
        return $this->renderCartTab('toPay');
    }

    public function showToReceive(): View
    {
        return $this->renderCartTab('toReceive');
    }

    public function showDelivered(): View
    {
        return $this->renderCartTab('delivered');
    }

    public function showCartHistory(): View
    {
        return $this->renderCartTab('history');
    }

    public function account(): View
    {
        return $this->renderAccountTab('account');
    }

    public function showPayment(): View
    {
        return $this->renderAccountTab('payment');
    }

    public function showSupport(): View
    {
        return $this->renderAccountTab('support');
    }

    public function showChat(): View
    {
        return $this->renderAccountTab('chat');
    }

    public function showHelp(): View
    {
        return $this->renderAccountTab('help');
    }

    public function showAccountHistory(): View
    {
        return $this->renderAccountTab('history');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kilo' => 'required|numeric|min:0',
            'stock_in_kilos' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'seller_name' => 'nullable|string|max:255',
            'seller_contact' => 'nullable|string|max:255',
            'seller_address' => 'nullable|string|max:255',
            'harvested_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480', // 20MB limit
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            try {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($validated['name']) . '.' . $image->getClientOriginalExtension();
                
                // Use Storage for better file handling
                $path = $image->storeAs('images', $imageName, 'public');
                
                // Optimize image if it's too large using GD library
                $fullPath = storage_path('app/public/' . $path);
                if (file_exists($fullPath) && function_exists('imagecreatefromjpeg')) {
                    $this->optimizeImage($fullPath);
                }
                
                $imagePath = 'storage/' . $path;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload image: ' . $e->getMessage());
            }
        }

        $product = Product::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . time(),
            'price_per_kilo' => $validated['price_per_kilo'],
            'stock_in_kilos' => $validated['stock_in_kilos'],
            'description' => $validated['description'] ?? null,
            'seller_name' => $validated['seller_name'] ?? Auth::user()->name,
            'seller_contact' => $validated['seller_contact'] ?? null,
            'seller_address' => $validated['seller_address'] ?? null,
            'harvested_at' => $validated['harvested_at'] ?? now(),
            'image_path' => $imagePath,
            'status' => 'available',
        ]);

        // Verify product was created
        if (!$product->id) {
            return redirect()->back()->with('error', 'Failed to create product. Please try again.');
        }

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'add_product',
            'description' => "Added product: {$product->name}",
            'related_type' => 'Product',
            'related_id' => $product->id,
        ]);

        return redirect()->route('account')->with('success', 'Product added successfully! View it in the <a href="' . route('products') . '" class="text-decoration-underline">Products page</a>.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kilo' => 'required|numeric|min:0',
            'stock_in_kilos' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'seller_name' => 'nullable|string|max:255',
            'seller_contact' => 'nullable|string|max:255',
            'seller_address' => 'nullable|string|max:255',
            'harvested_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480', // 20MB limit
        ]);

        if ($request->hasFile('image')) {
            try {
                // Delete old image if exists
                if ($product->image_path && Storage::disk('public')->exists(str_replace('storage/', '', $product->image_path))) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $product->image_path));
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($validated['name']) . '_' . $product->id . '.' . $image->getClientOriginalExtension();
                
                // Use Storage for better file handling
                $path = $image->storeAs('images', $imageName, 'public');
                
                // Optimize image if it's too large using GD library
                $fullPath = storage_path('app/public/' . $path);
                if (file_exists($fullPath) && function_exists('imagecreatefromjpeg')) {
                    $this->optimizeImage($fullPath);
                }
                
                $validated['image_path'] = 'storage/' . $path;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload image: ' . $e->getMessage());
            }
        }

        $validated['slug'] = Str::slug($validated['name']) . '-' . $product->id;
        $product->update($validated);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'update_product',
            'description' => "Updated product: {$product->name}",
            'related_type' => 'Product',
            'related_id' => $product->id,
        ]);

        return redirect()->route('account')->with('success', 'Product updated successfully!');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $productName = $product->name;
        $product->delete();

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'delete_product',
            'description' => "Deleted product: {$productName}",
            'related_type' => 'Product',
            'related_id' => null,
        ]);

        return redirect()->route('account')->with('success', 'Product deleted successfully!');
    }

    public function addToCart(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock_in_kilos,
        ]);

        $cartItem = CartItem::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'price_per_kilo' => $product->price_per_kilo,
            'is_paid' => false,
            'status' => 'to_pay',
            'status_updated_at' => now(),
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'buy',
            'description' => "Added {$validated['quantity']} kg of {$product->name} to cart",
            'related_type' => 'CartItem',
            'related_id' => $cartItem->id,
        ]);

        return redirect()->route('cart.toPay')->with('success', 'Product added to cart!');
    }

    private function renderCartTab(string $tab): View
    {
        abort_unless(in_array($tab, self::CART_TABS, true), 404);

        // Update statuses before rendering
        $this->updateCartItemStatuses();

        $query = CartItem::query()
            ->where('user_id', Auth::id())
            ->with('product');

        match ($tab) {
            'paid' => $query->where('status', 'paid'),
            'toPay' => $query->where('status', 'to_pay'),
            'toReceive' => $query->where('status', 'to_receive'),
            'delivered' => $query->where('status', 'delivered'),
            'history' => $query,
            default => $query,
        };

        $cartItems = $query->latest()->get();
        $featuredProduct = $cartItems->first()?->product;

        return view('cart', [
            'activeTab' => $tab,
            'cartItems' => $cartItems,
            'featuredProduct' => $featuredProduct,
        ]);
    }

    private function renderAccountTab(string $tab): View
    {
        abort_unless(in_array($tab, self::ACCOUNT_TABS, true), 404);

        $products = Product::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $data = [
            'activeTab' => $tab,
            'products' => $products,
            'featuredProduct' => $products->first(),
        ];

        if ($tab === 'support') {
            $data['tickets'] = SupportTicket::where('user_id', Auth::id())->latest()->get();
        } elseif ($tab === 'chat') {
            $data['messages'] = ChatMessage::where('user_id', Auth::id())->latest()->take(50)->get()->reverse();
        } elseif ($tab === 'history') {
            $data['activities'] = ActivityHistory::where('user_id', Auth::id())->latest()->take(20)->get();
        } elseif ($tab === 'payment') {
            $data['cartItems'] = CartItem::where('user_id', Auth::id())
                ->whereIn('status', ['to_pay', 'paid'])
                ->with('product')
                ->latest()
                ->get();
        }

        return view('account', $data);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480', // 20MB limit
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_picture')) {
            try {
                // Delete old profile picture if exists
                if ($user->profile_picture && Storage::disk('public')->exists(str_replace('storage/', '', $user->profile_picture))) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $user->profile_picture));
                } elseif ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
                    @unlink(public_path($user->profile_picture));
                }
                
                $image = $request->file('profile_picture');
                $imageName = 'profile_' . time() . '_' . Str::slug($user->name) . '.' . $image->getClientOriginalExtension();
                
                // Use Storage for better file handling
                $path = $image->storeAs('images', $imageName, 'public');
                
                // Optimize image if it's too large
                $fullPath = storage_path('app/public/' . $path);
                if (file_exists($fullPath) && function_exists('imagecreatefromjpeg')) {
                    $this->optimizeImage($fullPath, 800); // Profile pictures should be smaller
                }
                
                $validated['profile_picture'] = 'storage/' . $path;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload profile picture: ' . $e->getMessage());
            }
        }

        $user->update($validated);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'update_profile',
            'description' => 'Updated profile information',
            'related_type' => 'User',
            'related_id' => $user->id,
        ]);

        return redirect()->route('account')->with('success', 'Profile updated successfully!');
    }

    public function createSupportTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'create_ticket',
            'description' => "Created support ticket: {$ticket->subject}",
            'related_type' => 'SupportTicket',
            'related_id' => $ticket->id,
        ]);

        return redirect()->route('support')->with('success', 'Support ticket created successfully!');
    }

    public function sendChatMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        ChatMessage::create([
            'user_id' => Auth::id(),
            'message' => $validated['message'],
            'is_from_user' => true,
        ]);

        // Simple auto-reply logic
        $userMessage = strtolower($validated['message']);
        $reply = 'Thank you for your message! ';

        if (str_contains($userMessage, 'order') || str_contains($userMessage, 'delivery')) {
            $reply .= 'Your order is being processed. You will receive updates via email.';
        } elseif (str_contains($userMessage, 'payment') || str_contains($userMessage, 'pay')) {
            $reply .= 'You can make payments through GCash or Bank Transfer in the Payment section.';
        } elseif (str_contains($userMessage, 'product') || str_contains($userMessage, 'quality')) {
            $reply .= 'We ensure all products are fresh and of high quality. If you have concerns, please create a support ticket.';
        } else {
            $reply .= 'Our team will get back to you within 24 hours. For urgent matters, please create a support ticket.';
        }

        ChatMessage::create([
            'user_id' => Auth::id(),
            'message' => $reply,
            'is_from_user' => false,
        ]);

        return redirect()->route('chat')->with('success', 'Message sent!');
    }

    public function processPayment(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->update([
            'is_paid' => true,
            'paid_at' => now(),
            'status' => 'paid',
            'status_updated_at' => now(),
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'payment',
            'description' => "Paid for {$cartItem->quantity} kg of {$cartItem->product->name}",
            'related_type' => 'CartItem',
            'related_id' => $cartItem->id,
        ]);

        // Auto-move to "to_receive" after payment (simulated)
        // In production, use Laravel's task scheduler or jobs
        $this->updateCartItemStatuses();

        return redirect()->route('cart.paid')->with('success', 'Payment processed successfully!');
    }

    private function updateCartItemStatuses(): void
    {
        // Move paid items to "to_receive" after 1 minute
        CartItem::where('status', 'paid')
            ->where('status_updated_at', '<=', now()->subMinute())
            ->update([
                'status' => 'to_receive',
                'status_updated_at' => now(),
            ]);

        // Move "to_receive" items to "delivered" after 5 minutes
        CartItem::where('status', 'to_receive')
            ->where('status_updated_at', '<=', now()->subMinutes(5))
            ->update([
                'status' => 'delivered',
                'status_updated_at' => now(),
            ]);
    }

    public function removeCartItem(CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        if ($cartItem->status !== 'paid' && $cartItem->status !== 'delivered') {
            return redirect()->back()->with('error', 'You can only remove items after payment!');
        }

        $cartItem->delete();

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'action' => 'remove_cart_item',
            'description' => "Removed {$cartItem->product->name} from cart",
            'related_type' => 'CartItem',
            'related_id' => $cartItem->id,
        ]);

        return redirect()->back()->with('success', 'Item removed successfully!');
    }

    public function showHelpGuide(string $topic): View
    {
        $guides = [
            'placing-an-order' => [
                'title' => 'Placing an Order',
                'steps' => [
                    'Browse products in the Products section',
                    'Click on a product to view details',
                    'Select the quantity you want to purchase',
                    'Click "Buy Now" to add to cart',
                    'Go to Cart and proceed to payment',
                ],
            ],
            'tracking-deliveries' => [
                'title' => 'Tracking Deliveries',
                'steps' => [
                    'Go to Cart section',
                    'Check the "To Receive" tab for items being prepared',
                    'Check the "Delivered" tab for completed orders',
                    'Contact support if you have delivery concerns',
                ],
            ],
            'payment-methods' => [
                'title' => 'Payment Methods',
                'steps' => [
                    'Go to Cart and select items to pay',
                    'Click on payment options (GCash or Bank Transfer)',
                    'Complete the payment process',
                    'Your items will move to "Paid" section',
                    'Wait for order processing and delivery',
                ],
            ],
        ];

        $guide = $guides[$topic] ?? null;

        if (!$guide) {
            abort(404);
        }

        return view('help-guide', ['guide' => $guide]);
    }

    /**
     * Optimize image using GD library
     */
    private function optimizeImage(string $filePath, int $maxWidth = 1920): void
    {
        if (!function_exists('imagecreatefromjpeg')) {
            return;
        }

        try {
            $imageInfo = getimagesize($filePath);
            if (!$imageInfo) {
                return;
            }

            [$width, $height, $type] = $imageInfo;

            // Only resize if image is larger than max width
            if ($width <= $maxWidth) {
                return;
            }

            $newHeight = (int) (($maxWidth / $width) * $height);
            $newWidth = $maxWidth;

            // Create image resource based on type
            switch ($type) {
                case IMAGETYPE_JPEG:
                    $source = imagecreatefromjpeg($filePath);
                    break;
                case IMAGETYPE_PNG:
                    $source = imagecreatefrompng($filePath);
                    break;
                case IMAGETYPE_GIF:
                    $source = imagecreatefromgif($filePath);
                    break;
                case IMAGETYPE_WEBP:
                    if (function_exists('imagecreatefromwebp')) {
                        $source = imagecreatefromwebp($filePath);
                    } else {
                        return;
                    }
                    break;
                default:
                    return;
            }

            if (!$source) {
                return;
            }

            // Create new image with new dimensions
            $destination = imagecreatetruecolor($newWidth, $newHeight);

            // Preserve transparency for PNG and GIF
            if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
                imagealphablending($destination, false);
                imagesavealpha($destination, true);
                $transparent = imagecolorallocatealpha($destination, 255, 255, 255, 127);
                imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
            }

            // Resize image
            imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Save optimized image
            switch ($type) {
                case IMAGETYPE_JPEG:
                    imagejpeg($destination, $filePath, 85);
                    break;
                case IMAGETYPE_PNG:
                    imagepng($destination, $filePath, 8);
                    break;
                case IMAGETYPE_GIF:
                    imagegif($destination, $filePath);
                    break;
                case IMAGETYPE_WEBP:
                    if (function_exists('imagewebp')) {
                        imagewebp($destination, $filePath, 85);
                    }
                    break;
            }

            // Free memory
            imagedestroy($source);
            imagedestroy($destination);
        } catch (\Exception $e) {
            // If optimization fails, continue with original image
        }
    }
}
