<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserFavorite;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.show');
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        try {
            \Log::info('Profile update started', ['user_id' => auth()->id(), 'data' => $request->all()]);
            
            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $user = auth()->user();
            $data = $request->only(['name', 'phone', 'address']);
            
            \Log::info('Data to update', ['data' => $data]);
            
            if ($request->hasFile('avatar')) {
                \Log::info('Avatar file detected');
                // Delete old avatar if exists
                if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
                    Storage::delete('public/' . $user->avatar);
                }
                
                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $data['avatar'] = $avatarPath;
                \Log::info('Avatar stored', ['path' => $avatarPath]);
            }
            
            $result = $user->update($data);
            \Log::info('Update result', ['success' => $result]);

            return redirect()->route('profile.show')->with('success', 'Profile berhasil diperbarui!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error', ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Profile update error', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function orders()
    {
        $orders = auth()->user()->orders()
                    ->with(['orderItems.product'])
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        // Group orders by product
        $groupedOrders = [];
        foreach ($orders as $order) {
            foreach ($order->orderItems as $item) {
                $productKey = $item->product_id ?: 'deleted_' . $item->product_name;
                $productName = $item->product ? $item->product->name : $item->product_name;
                $productImage = $item->product ? $item->product->image : null;
                
                if (!isset($groupedOrders[$productKey])) {
                    $groupedOrders[$productKey] = [
                        'product_name' => $productName,
                        'product_image' => $productImage,
                        'total_orders' => 0,
                        'total_quantity' => 0,
                        'orders' => []
                    ];
                }
                
                $groupedOrders[$productKey]['total_orders']++;
                $groupedOrders[$productKey]['total_quantity'] += $item->quantity;
                $groupedOrders[$productKey]['orders'][] = [
                    'order' => $order,
                    'item' => $item
                ];
            }
        }
        
        // Sort by total orders descending
        uasort($groupedOrders, function($a, $b) {
            return $b['total_orders'] - $a['total_orders'];
        });
        
        return view('profile.orders', compact('groupedOrders'));
    }
    
    public function favorites()
    {
        $favorites = UserFavorite::where('user_id', auth()->id())
                                ->with('product')
                                ->orderBy('created_at', 'desc')
                                ->get();
        
        return view('profile.favorites', compact('favorites'));
    }
    
    public function removeAvatar()
    {
        $user = auth()->user();
        
        if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
            Storage::delete('public/' . $user->avatar);
        }
        
        $user->update(['avatar' => null]);
        
        return redirect()->route('profile.edit')->with('success', 'Foto profile berhasil dihapus!');
    }
}