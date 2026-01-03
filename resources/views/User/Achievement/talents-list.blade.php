@forelse ($talents as $user)
    @include('User.Achievement.talents-card', ['user' => $user])
@empty
    <div class="text-center py-16">
        <div class="text-8xl mb-6">🎯</div>
        <h3 class="text-2xl font-semibold text-gray-600 mb-3">Tidak ada talent</h3>
        <p class="text-gray-500 text-lg">Coba kata kunci lain atau ubah filter.</p>
    </div>
@endforelse

@if ($talents->hasPages())
    <div class="mt-8">{{ $talents->links() }}</div>
@endif