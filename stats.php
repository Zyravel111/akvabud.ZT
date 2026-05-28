<section id="stats" class="py-16 bg-[#023e8a] text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-gradient-to-r from-[#00b4db] via-transparent to-[#90e0ef]"></div>
    
    <div class="relative max-w-6xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-10 text-center px-8">
        
        <!-- 1. Роки досвіду -->
        <div class="stat-item">
            <div id="years" class="stat-number text-6xl md:text-7xl font-bold">0</div>
            <p class="stat-text mt-3 text-lg"><?php echo $t['stat_exp']; ?></p>
        </div>
        
        <!-- 2. Проєкти -->
        <div class="stat-item">
            <div id="projectsCount" class="stat-number text-6xl md:text-7xl font-bold">0</div>
            <p class="stat-text mt-3 text-lg"><?php echo $t['stat_prj']; ?></p>
        </div>
        
        <!-- 3. Клієнти -->
        <div class="stat-item">
            <div id="clients" class="stat-number text-6xl md:text-7xl font-bold">0</div>
            <p class="stat-text mt-3 text-lg"><?php echo $t['stat_cli']; ?></p>
        </div>
        
        <!-- 4. Міста -->
        <div class="stat-item">
            <div id="cities" class="stat-number text-6xl md:text-7xl font-bold">0</div>
            <p class="stat-text mt-3 text-lg"><?php echo $t['stat_cit']; ?></p>
        </div>
        
    </div>
</section>