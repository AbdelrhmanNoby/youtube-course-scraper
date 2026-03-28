@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative bg-on-secondary-fixed pt-20 pb-40 overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-secondary rounded-full blur-[100px]"></div>
    </div>
    <div class="max-w-7xl mx-auto px-6 text-center relative z-10">
        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 leading-tight">جمع الدورات التعليمية من يوتيوب</h1>
        <p class="text-xl text-secondary-fixed-dim max-w-2xl mx-auto mb-12">
            أدخل التصنيفات واضغط ابدأ - النظام سيجمع الدورات تلقائياً باستخدام الذكاء الاصطناعي لتقديم أفضل المحتوى التعليمي المنظم.
        </p>
    </div>
</section>

<!-- Main Scraper Card -->
<section class="max-w-5xl mx-auto px-6 -mt-24 relative z-20">
    <div class="bg-surface-container-lowest rounded-2xl shadow-2xl p-8 md:p-10 border border-outline-variant/10">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="md:col-span-3 space-y-4">
                <label class="block font-bold text-on-surface text-lg text-right">أدخل التصنيفات (كل تصنيف في سطر جديد)</label>
                <textarea id="categories-input" class="w-full bg-surface-container-low border-none rounded-xl p-6 text-lg focus:ring-2 focus:ring-primary/30 transition-all text-right" placeholder="التسويق&#10;البرمجة&#10;الجرافيكس&#10;الهندسة&#10;إدارة الأعمال" rows="5"></textarea>
            </div>
            <div class="flex flex-col justify-end gap-4">
                <button id="start-btn" type="button" class="primary-gradient text-white py-4 rounded-xl font-bold text-xl shadow-lg hover:shadow-primary/20 active:scale-95 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" data-icon="play_arrow" data-weight="fill">play_arrow</span>
                    ابدأ الجمع
                </button>
                <button id="main-cancel-btn" type="button" class="bg-surface-container-low text-on-surface-variant py-4 rounded-xl font-bold text-xl border border-outline-variant hover:bg-surface-container-high active:scale-95 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" data-icon="stop" data-weight="fill">stop</span>
                    إيقاف
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Results Section -->
<main class="max-w-7xl mx-auto px-6 py-20">
    <!-- Results Header -->
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
        <div class="text-right">
            <h2 class="text-3xl font-bold text-on-surface mb-2">الدورات المكتشفة</h2>
            <p class="text-secondary font-medium">تم العثور على <span class="text-primary font-bold">{{ $playlists->total() }}</span> دورة في <span class="text-primary font-bold">{{ $categories->count() }}</span> تصنيفات</p>
        </div>
        <!-- Filters -->
        <div class="flex flex-wrap gap-3">
            <button class="px-6 py-2 rounded-full font-bold bg-primary text-on-primary shadow-md transition-all">الكل ({{ $playlists->total() }})</button>
            @foreach($categories as $category)
                <button class="px-6 py-2 rounded-full font-bold bg-surface-container-high text-on-surface-variant hover:bg-surface-container-highest transition-all">{{ $category->name }} ({{ $category->playlists_count }})</button>
            @endforeach
        </div>
    </div>

    <!-- Course Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($playlists as $playlist)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col overflow-hidden">
                <!-- Image Wrapper -->
                <div class="relative aspect-video w-full overflow-hidden">
                    <img src="{{ $playlist->thumbnail ?? 'https://placehold.co/600x400' }}" class="w-full h-full object-cover" alt="{{ $playlist->title }}">
                    
                    <!-- Top Right Badge (Lesson Count) -->
                    <div class="absolute top-3 right-3 badge-lesson px-3 py-1 rounded-full text-sm font-bold shadow-sm">
                        {{ $playlist->lesson_count ?? 0 }} درس
                    </div>
                    
                    <!-- Bottom Left Badge (Duration) -->
                    <div class="absolute bottom-3 left-3 badge-duration px-3 py-1.5 rounded-lg text-sm font-bold shadow-sm">
                        {{ $playlist->total_duration ?? '0 ساعات 0 دقيقة' }}
                    </div>
                </div>
                
                <!-- Card Body -->
                <div class="p-5 flex flex-col flex-grow text-right">
                    <!-- Title -->
                    <h3 class="text-xl font-bold card-title mb-4 leading-snug line-clamp-2">
                        <a href="https://www.youtube.com/playlist?list={{ $playlist->playlist_id }}" target="_blank" class="hover:text-[#d63f31] transition-colors">
                            {{ $playlist->title }}
                        </a>
                    </h3>
                    
                    <!-- Channel Info -->
                    <div class="flex items-center justify-end gap-1 channel-text mb-4 pb-4 border-b border-gray-100">
                        <span class="text-sm font-medium">{{ $playlist->channel_name }}</span>
                        <span class="material-symbols-outlined icon-person">person</span>
                    </div>
                    
                    <!-- Footer Row -->
                    <div class="mt-auto flex items-center justify-between">
                        <!-- Right side: Category Badge -->
                        <div class="badge-category px-4 py-1.5 rounded-full text-sm font-bold">
                            {{ $playlist->category->name ?? 'بدون تصنيف' }}
                        </div>
                        
                        <!-- Left side: Views -->
                        <div class="text-views text-sm font-medium">
                            {{ $playlist->views_count ?? '0 مشاهدة' }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-12 flex justify-center w-full">
        {{ $playlists->links() }}
    </div>
</main>

<!-- Modal Overlay -->
<div id="delivery-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-on-surface/20 modal-blur p-4">
    <div class="bg-surface-container-lowest w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden relative border border-outline-variant/10">
        <div class="p-6 border-b border-surface-container-high flex justify-between items-center flex-row-reverse">
            <h3 class="text-2xl font-bold text-primary">جاري تجهيز طلبك...</h3>
            <button id="cancel-task-btn" class="bg-surface-container-low text-on-surface-variant px-4 py-2 rounded-xl font-bold text-sm border border-outline-variant hover:bg-surface-container-high active:scale-95 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-sm" data-icon="stop" data-weight="fill">stop</span>
                إيقاف
            </button>
        </div>
        <div class="relative h-80 bg-surface overflow-hidden flex flex-col justify-end">
            <div class="absolute top-12 left-12 z-10">
                <div class="relative group">
                    <img class="w-40 h-40 object-contain drop-shadow-xl" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB51FVrBP-FBAKYQYPlHfbYqzTpAccr9JP5drk5mfTaA3Koab01ikXvicRnYYL1tjHuAClFYyol8eaQKq78-clVFNK1yGVvC7dHvhaL3WcxJvGtrJ7DaGCCfFVngZ5f5UcaAJG-LRvDU8OsFBAr2sy3l7NH2Uk9yIxhb7HmIXJvQ3pNjrySauChK_VzKzgRssgKh_ngJfbHwjN7BSYFJwHOeE1m4HmrD6bReRxj5PjqXAS0KLiOS1jjTuNrTK2k3NU-UmKlbjhwxic"/>
                    <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 h-4 w-24 bg-primary/10 blur-xl rounded-full"></div>
                </div>
            </div>
            <div class="absolute inset-0 pointer-events-none opacity-40">
                <span class="material-symbols-outlined absolute top-10 right-20 text-4xl text-secondary/20">cloud</span>
                <span class="material-symbols-outlined absolute top-24 right-40 text-3xl text-secondary/20">cloud</span>
                <span class="material-symbols-outlined absolute bottom-24 left-1/4 text-primary/10">auto_awesome</span>
            </div>
            <div class="relative h-20 w-full bg-surface-container-highest/50 flex items-center">
                <div class="road-pattern w-full h-1 opacity-40"></div>
                <div class="absolute inset-0 flex items-center animate-delivery">
                    <div class="relative">
                        <img class="w-24 h-24 object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYz5e9mn9RpBxsRu9CW34Vy95Vz_b6aUpC7rkqxiVtHAKgvDzAbO0zZTjzO5sj_bKWRl7fQitlcWmGDo-SEBAytRuUM0eIdQ4Qul7-sPz2GXyx9B-8dZ-I4GQSLY7l3TABwwIvdIC3FFN-gkne76lj5UUJfXOpXALmZrpYdmlx46DiXNny0Av6T2lF8BeErAnZvCzd9EoVWl1WlnPdHrWGfBpk15Wz7OwBaxnFfoZE5WcCMluDDd15_ZdQN6kqP79O7TJX2U9E5W0"/>
                        <div class="absolute -right-4 bottom-4 flex gap-1">
                            <div class="w-2 h-2 rounded-full bg-slate-300 animate-pulse"></div>
                            <div class="w-1.5 h-1.5 rounded-full bg-slate-200 animate-pulse delay-75"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-8 text-center space-y-4">
            <p id="modal-message" class="text-secondary text-lg">نقوم الآن بجمع كافة بيانات الدورة من يوتيوب وتنسيقها لك في ملف واحد جاهز.</p>
            <div class="flex items-center justify-center gap-3">
                <div class="flex gap-1">
                    <span class="w-2 h-2 rounded-full bg-primary animate-bounce"></span>
                    <span class="w-2 h-2 rounded-full bg-primary animate-bounce" style="animation-delay: 0.2s"></span>
                    <span class="w-2 h-2 rounded-full bg-primary animate-bounce" style="animation-delay: 0.4s"></span>
                </div>
                <span id="modal-submessage" class="text-sm font-bold text-primary">انتظر قليلاً، المتعة ستبدأ قريباً</span>
            </div>
        </div>
        <div class="h-1.5 w-full bg-surface-container-high">
            <div class="h-full bg-primary transition-all duration-[6000ms] ease-linear" style="width: 100%;"></div>
        </div>
    </div>
</div>
@endsection
