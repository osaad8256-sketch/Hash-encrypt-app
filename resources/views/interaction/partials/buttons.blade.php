<div class="flex items-center gap-4 flex-wrap">
    <!-- ===== الإعجاب ===== -->
    <button onclick="toggleLike('{{ $serviceName }}', true)"
            class="flex items-center gap-1 px-3 py-1 rounded-full bg-[#12121a] border border-[#1a1a2e] hover:border-[#00ff88] transition text-[#e8e8f0] hover:text-[#00ff88]">
        <i class="fas fa-thumbs-up"></i>
        <span id="likes-{{ $serviceName }}">0</span>
    </button>

    <button onclick="toggleLike('{{ $serviceName }}', false)"
            class="flex items-center gap-1 px-3 py-1 rounded-full bg-[#12121a] border border-[#1a1a2e] hover:border-red-500 transition text-[#e8e8f0] hover:text-red-500">
        <i class="fas fa-thumbs-down"></i>
        <span id="dislikes-{{ $serviceName }}">0</span>
    </button>

    <!-- ===== التقييم بالنجوم ===== -->
    <div class="flex items-center gap-1">
        @for($i = 1; $i <= 5; $i++)
        <button onclick="rateService('{{ $serviceName }}', {{ $i }})"
                class="text-2xl hover:scale-110 transition"
                id="star-{{ $serviceName }}-{{ $i }}">
            <i class="far fa-star text-yellow-400"></i>
        </button>
        @endfor
        <span id="rating-{{ $serviceName }}" class="text-sm text-[#8892a0] mr-2">0.0</span>
    </div>
</div>

<script>
    function toggleLike(service, isLike) {
        fetch('{{ route("interaction.like") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                service_name: service,
                is_like: isLike
            })
        })
        .then(response => response.json())
        .then(data => {
            loadStats(service);
        })
        .catch(error => console.error('Error:', error));
    }

    function rateService(service, rating) {
        fetch('{{ route("interaction.rate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                service_name: service,
                rating: rating
            })
        })
        .then(response => response.json())
        .then(data => {
            loadStats(service);
        })
        .catch(error => console.error('Error:', error));
    }

    function loadStats(service) {
        fetch('{{ route("interaction.stats", "") }}/' + service)
        .then(response => response.json())
        .then(data => {
            document.getElementById('likes-' + service).textContent = data.likes || 0;
            document.getElementById('dislikes-' + service).textContent = data.dislikes || 0;
            document.getElementById('rating-' + service).textContent = data.rating || 0;

            // تحديث النجوم
            const rating = data.rating || 0;
            for (let i = 1; i <= 5; i++) {
                const star = document.getElementById('star-' + service + '-' + i);
                if (star) {
                    if (i <= Math.round(rating)) {
                        star.innerHTML = '<i class="fas fa-star text-yellow-400"></i>';
                    } else {
                        star.innerHTML = '<i class="far fa-star text-yellow-400"></i>';
                    }
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // تحميل الإحصائيات عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        loadStats('{{ $serviceName }}');
    });
</script>
