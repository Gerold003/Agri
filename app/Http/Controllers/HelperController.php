<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class HelperController extends Controller
{
    public function dashboard()
    {
        $products = Product::where('is_active', true)->get();
        
        // Get the current order for the logged-in helper
        $currentOrder = Order::where('helper_id', auth()->id())
            ->where('status', 'preparing')
            ->with('items.product')
            ->first();

        return view('helper.dashboard', compact('products', 'currentOrder'));
    }

    public function prepareOrder(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'unit' => 'required|in:sack,kilo,piece',
            'quantity' => 'required|numeric|min:0.1',
        ]);

        // Get or create current order
        $order = Order::where('helper_id', auth()->id())
            ->where('status', 'preparing')
            ->first();

        if (!$order) {
            $order = Order::create([
                'order_number' => 'ORD-' . time(),
                'helper_id' => auth()->id(),
                'status' => 'preparing'
            ]);
        }

        // Add item to order without price (price will be set by cashier)
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $validated['product_id'],
            'unit' => $validated['unit'],
            'quantity' => $validated['quantity'],
            'price' => null,
            'subtotal' => null
        ]);

        return redirect()->route('helper.dashboard')->with('success', 'Product added to order!');
    }

    public function removeOrderItem(OrderItem $item)
    {
        // Check if the item belongs to the current user's order
        if ($item->order->helper_id === auth()->id() && $item->order->status === 'preparing') {
            $item->delete();
            return redirect()->route('helper.dashboard')->with('success', 'Item removed from order!');
        }

        return redirect()->route('helper.dashboard')->with('error', 'Cannot remove item!');
    }

    public function submitOrder(Order $order)
    {
        // Check if the order belongs to the current user and is in preparing status
        if ($order->helper_id === auth()->id() && $order->status === 'preparing') {
            $order->update(['status' => 'ready']);
            return response()->json(['success' => true, 'message' => 'Order sent to cashier successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Cannot submit order!'], 403);
    }
}