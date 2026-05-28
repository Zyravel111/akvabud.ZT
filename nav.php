<nav class="bg-[#003087] sticky top-0 z-50 shadow-xl">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="./images/logooo.png" class="h-10 object-contain">
            <span class="text-white text-2xl font-bold tracking-tight">АкваБуд</span>
        </div>
        <div class="hidden md:flex items-center gap-8 text-white text-base font-medium">
            <a href="#services" class="hover:text-[#90e0ef] transition"><?php echo $t['nav_services']; ?></a>
            <a href="#projects" class="hover:text-[#90e0ef] transition"><?php echo $t['nav_projects']; ?></a>
            <a href="#advantages" class="hover:text-[#90e0ef] transition"><?php echo $t['nav_why_us']; ?></a>
            <a href="#reviews" class="hover:text-[#90e0ef] transition"><?php echo $t['nav_reviews']; ?></a>
            <a href="#cost-calculation" class="hover:text-[#90e0ef] transition flex items-center gap-2">
                <i class="fas fa-calculator"></i> <?php echo $t['nav_cost']; ?>
            </a>
            <div class="flex gap-2 ml-4">
                <a href="?lang=uk" class="lang-btn <?php echo $lang == 'uk' ? 'active' : ''; ?>">UA</a>
                <span class="opacity-30">|</span>
                <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
            </div>
        </div>
        <button onclick="openCallForm()" 
    class="bg-gradient-to-r from-[#00b4db] to-[#0077b6] px-6 py-3 rounded-2xl text-white text-sm font-semibold hover:scale-105 transition shadow-lg">
    <?php echo $t['nav_call']; ?>
</button>
    </div>
</nav>