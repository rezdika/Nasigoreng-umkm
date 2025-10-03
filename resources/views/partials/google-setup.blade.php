<!-- Google OAuth Setup Notice -->
@if(session('error') && str_contains(session('error'), 'Google OAuth'))
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
    <div class="flex items-start">
        <i class="fas fa-exclamation-triangle text-yellow-600 mt-1 mr-3"></i>
        <div>
            <h3 class="text-yellow-800 font-semibold mb-2">Setup Google OAuth</h3>
            <p class="text-yellow-700 text-sm mb-3">{{ session('error') }}</p>
            <div class="text-sm text-yellow-700">
                <p class="font-medium mb-2">Untuk mengaktifkan login Google:</p>
                <ol class="list-decimal list-inside space-y-1 ml-4">
                    <li>Buat project di <a href="https://console.developers.google.com/" target="_blank" class="text-blue-600 underline">Google Console</a></li>
                    <li>Aktifkan Google+ API</li>
                    <li>Buat OAuth 2.0 credentials</li>
                    <li>Tambahkan redirect URI: <code class="bg-yellow-100 px-1 rounded">http://localhost:8000/auth/google/callback</code></li>
                    <li>Update file .env dengan Client ID dan Secret</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endif
