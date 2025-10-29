<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    // ==========================================================
    // METHOD 1: Buat Form Post Biasa (posts.store)
    // ==========================================================
    public function store(Request $request)
    {
        // 1. Validasi form post biasa
        $validated = $request->validate([
            'community_id' => 'required|exists:communities,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'video' => 'nullable|mimetypes:video/mp4|max:1024000',
        ]);

        // 2. Handle Uploads
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('posts/images', 'public') : null;
        $videoPath = $request->hasFile('video') ? $request->file('video')->store('posts/videos', 'public') : null;

        // 3. Simpen ke Database
        $post = Post::create([
            'user_id' => Auth::id(), 
            'community_id' => $validated['community_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'video' => $videoPath,
            'type' => 'post', // <-- KASIH TANDA KALO INI 'POST' BIASA
        ]);

        // 4. Redirect
        return redirect()->route('communities.show', [
            'community' => $validated['community_id'] 
        ])->with('success', 'Post berhasil dibuat!');
    }

    // ==========================================================
    // METHOD 2: Buat Form Jual Beli (listings.store)
    // ==========================================================
    public function storeListing(Request $request)
    {
        // 1. Validasi (TAMBAHIN VALIDASI 'image')
        $validated = $request->validate([
            'community_id' => 'required|exists:communities,id',
            'title' => 'required|string|max:255',
            'listing_type' => 'required|in:jual,beli',
            'condition' => 'nullable|in:baru,bekas',
            'price' => 'nullable|numeric|min:0',
            'listing_description' => 'nullable|string',
            'image' => 'nullable|image|max:10240', // <-- ⚡️ TAMBAHAN VALIDASI
        ]);

        // 2. ⚡️ TAMBAHAN: Handle Upload Image ⚡️
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpen di 'public/posts/images' (biar gabung sama post biasa)
            $imagePath = $request->file('image')->store('posts/images', 'public');
        }

        // 3. Simpen ke Database
        $post = Post::create([
            'user_id' => Auth::id(), 
            'community_id' => $validated['community_id'],
            'title' => $validated['title'],
            'content' => $validated['listing_description'] ?? '', // <-- Udah bener pake ''
            
            'type' => 'listing', 
            'listing_type' => $validated['listing_type'],
            'condition' => $validated['condition'] ?? null,
            'price' => $validated['price'] ?? 0,
            
            'image' => $imagePath, // <-- ⚡️ SIMPEN PATH GAMBARNYA
        ]);

        // 4. Redirect
        return redirect()->route('communities.show', [
            'community' => $validated['community_id'] 
        ])->with('success', 'Barang Jual Beli berhasil diposting!');
    }

    // ... (method index, show, update, destroy lo yang lain) ...
}