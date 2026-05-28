<!-- HERO -->
<!-- HERO з автоматичною зміною фонових зображень -->
<section id="hero" class="hero relative h-screen flex items-center justify-center text-white overflow-hidden">
    
    <!-- Слайдер фонових зображень -->
    <div id="hero-slider" class="absolute inset-0 bg-cover bg-center transition-all duration-[2000ms] ease-in-out"></div>
    
    <!-- Градієнт для читабельності тексту -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70 pointer-events-none"></div>

    <!-- Контент -->
    <div class="relative z-10 text-center px-6 max-w-5xl" data-aos="fade-up">
        <h1 class="hero-title text-6xl md:text-7xl font-bold leading-none mb-6 drop-shadow-2xl">
            <?php echo $t['hero_title']; ?>
        </h1>
        <p class="text-2xl md:text-3xl text-[#bae6fd] mb-12 max-w-2xl mx-auto">
            <?php echo $t['hero_sub']; ?><br>
            <span class="font-semibold"><?php echo $t['hero_stats']; ?></span>
        </p>
        <div class="flex justify-center items-center">
            <a href="#projects" 
               class="border-2 border-white px-12 py-6 rounded-3xl text-2xl font-medium hover:bg-white/10 transition">
                <?php echo $t['hero_btn']; ?>
            </a>
        </div>
    </div>

    <!-- Бейджи внизу -->
    <div class="absolute bottom-16 left-10 bg-white/10 backdrop-blur-xl px-8 py-4 rounded-3xl flex items-center gap-3 text-sm z-20" data-aos="fade-up" data-aos-delay="600">
        <i class="fas fa-medal text-2xl text-amber-400"></i>
        <div>
            <div class="font-bold"><?php echo $t['badge_gar']; ?></div>
            <div class="text-xs opacity-90"><?php echo $t['badge_mat']; ?></div>
        </div>
    </div>

    <!-- Хвилька внизу -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden z-10">
        <svg viewBox="0 0 1440 200" class="w-full h-[150px]" preserveAspectRatio="none">
            <path fill="#f0f9ff" d="M0,160L60,144C120,128,240,96,360,80C480,64,600,64,720,80C840,96,960,128,1080,133.3C1200,139,1320,117,1380,106.7L1440,96V200H0Z"></path>
        </svg>
    </div>
</section>