@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <h1 class="text-4xl font-extrabold mb-2">Incubator</h1>
    <p class="text-gray-600 mb-8">Showcase project dan profil mahasiswa berbakat</p>

    {{-- Search & Filter (AJAX) --}}
    <div x-data="talentFilter()" class="mb-6 space-y-4">
        <input x-model="keyword" @input.debounce.300ms="loadData()" type="text" placeholder="Cari nama atau job title.." class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500">
        <div class="flex gap-3">
            <button @click="filter='';loadData()"        :class="filter==''?'bg-purple-600 text-white':'bg-gray-200'"        class="px-4 py-2 rounded-lg transition">Semua</button>
            <button @click="filter='popular';loadData()" :class="filter=='popular'?'bg-purple-600 text-white':'bg-gray-200'" class="px-4 py-2 rounded-lg transition">⭐ Populer</button>
            <button @click="filter='projects';loadData()" :class="filter=='projects'?'bg-purple-600 text-white':'bg-gray-200'" class="px-4 py-2 rounded-lg transition">📂 Project Terbanyak</button>
        </div>
    </div>

    {{-- Container hasil --}}
    <div id="talent-list">
        @include('User.Achievement.talents-list', ['talents' => $talents])
    </div>
</div>

<script>
const USER_LIKE_URL   = '{{ route("user.like",   ["id" => ":id"]) }}';
const USER_UNLIKE_URL = '{{ route("user.unlike", ["id" => ":id"]) }}';

function talentFilter() {
    return {
        keyword: '',
        filter : '',
        loadData(page = 1) {
            fetch(`/talents?search=${this.keyword}&filter=${this.filter}&page=${page}`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.text())
            .then(html => {
                document.getElementById('talent-list').innerHTML = html;
                attachLikeListeners();
            });
        }
    };
}

function attachLikeListeners() {
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
    });
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', likeHandler);
    });
}

async function likeHandler() {
    const projectId = this.dataset.projectId;
    const isLiked   = this.dataset.liked === 'true';
    const likeIcon  = this.querySelector('.like-icon');
    const likeCount = this.querySelector('.like-count');
    const current   = parseInt(likeCount.textContent) || 0;

    if (isLiked) {
        likeIcon.textContent = '🤍';
        likeIcon.classList.remove('text-red-500');
        likeIcon.classList.add('text-gray-400');
        likeCount.classList.remove('text-red-500');
        likeCount.classList.add('text-gray-600');
        likeCount.textContent = Math.max(0, current - 1);
        this.dataset.liked = 'false';
    } else {
        likeIcon.textContent = '❤️';
        likeIcon.classList.remove('text-gray-400');
        likeIcon.classList.add('text-red-500');
        likeCount.classList.remove('text-gray-600');
        likeCount.classList.add('text-red-500');
        likeCount.textContent = current + 1;
        this.dataset.liked = 'true';
    }

    this.disabled = true;

    try {
        const url = (isLiked ? USER_UNLIKE_URL : USER_LIKE_URL).replace(':id', projectId);
        const res = await fetch(url, {
            method : 'POST',
            headers: {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : '{{ csrf_token() }}',
                'Accept'       : 'application/json'
            },
            credentials: 'same-origin'
        });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = await res.json();
        if (!data.success) throw new Error(data.message || 'Fail');

        likeCount.textContent = data.likes_count;
        this.dataset.liked    = data.is_liked ? 'true' : 'false';

    } catch (e) {
        console.error(e);
        if (isLiked) {
            likeIcon.textContent = '❤️';
            likeIcon.classList.add('text-red-500');
            likeCount.classList.add('text-red-500');
            likeCount.textContent = current;
            this.dataset.liked = 'true';
        } else {
            likeIcon.textContent = '🤍';
            likeIcon.classList.add('text-gray-400');
            likeCount.classList.add('text-gray-600');
            likeCount.textContent = current;
            this.dataset.liked = 'false';
        }
        if (e.message.includes('401')) alert('Silakan login terlebih dahulu untuk like project!');
    } finally {
        this.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    attachLikeListeners();
});
</script>
@endsection