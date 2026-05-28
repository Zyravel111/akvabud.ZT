<section id="services" class="py-20 bg-[#f0f9ff]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="px-6 py-2 bg-[#bae6fd] text-[#0369a1] rounded-full text-sm font-semibold">
                <?php echo $t['s_title']; ?>
            </span>
            <h2 class="text-5xl font-bold text-[#023e8a] mt-4">
                <?php echo $t['s_desc']; ?>
            </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-10 items-stretch">
            <a href="build.php" class="group flex flex-col justify-between bg-white rounded-3xl p-8 shadow-xl hover:-translate-y-2 hover:shadow-2xl transition duration-500">
                <div class="flex justify-center">
                    <div class="w-52 h-52 rounded-full overflow-hidden border-[6px] border-white shadow-lg">
                        <img src="images/etap6.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                </div>
                <div class="w-14 h-14 mx-auto bg-[#e0f2fe] flex items-center justify-center rounded-full shadow -mt-10 mb-4">
                    <i class="fas fa-swimming-pool text-xl text-[#0284c7]"></i>
                </div>
                <div class="text-center flex flex-col flex-grow">
                    <h3 class="text-2xl font-bold mb-3"><?php echo $t['s1_t']; ?></h3>
                    <p class="text-slate-600 mb-6 min-h-[80px]"><?php echo $t['s1_d']; ?></p>
                    <div class="mt-auto">
                        <div class="w-full bg-[#0077b6] text-white py-3 rounded-xl font-semibold text-center hover:bg-[#023e8a] transition">
                            <?php echo $lang == 'uk' ? 'Переглянути' : 'View'; ?>
                        </div>
                    </div>
                </div>
            </a>

            <a href="design.php" class="group flex flex-col justify-between bg-white rounded-3xl p-8 shadow-xl hover:-translate-y-2 hover:shadow-2xl transition duration-500">
                <div class="flex justify-center">
                    <div class="w-52 h-52 rounded-full overflow-hidden border-[6px] border-white shadow-lg">
                        <img src="images/hero-design.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                </div>
                <div class="w-14 h-14 mx-auto bg-[#e0f2fe] flex items-center justify-center rounded-full shadow -mt-10 mb-4">
                    <i class="fas fa-palette text-xl text-[#0284c7]"></i>
                </div>
                <div class="text-center flex flex-col flex-grow">
                    <h3 class="text-2xl font-bold mb-3"><?php echo $t['s2_t']; ?></h3>
                    <p class="text-slate-600 mb-6 min-h-[80px]"><?php echo $t['s2_d']; ?></p>
                    <div class="mt-auto">
                        <div class="w-full bg-[#0077b6] text-white py-3 rounded-xl font-semibold text-center hover:bg-[#023e8a] transition">
                            <?php echo $lang == 'uk' ? 'Переглянути' : 'View'; ?>
                        </div>
                    </div>
                </div>
            </a>

            <a href="service.php" class="group flex flex-col justify-between bg-white rounded-3xl p-8 shadow-xl hover:-translate-y-2 hover:shadow-2xl transition duration-500">
                <div class="flex justify-center">
                    <div class="w-52 h-52 rounded-full overflow-hidden border-[6px] border-white shadow-lg">
                        <img src="images/hero-service.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                </div>
                <div class="w-14 h-14 mx-auto bg-[#e0f2fe] flex items-center justify-center rounded-full shadow -mt-10 mb-4">
                    <i class="fas fa-tools text-xl text-[#0284c7]"></i>
                </div>
                <div class="text-center flex flex-col flex-grow">
                    <h3 class="text-2xl font-bold mb-3"><?php echo $t['s3_t']; ?></h3>
                    <p class="text-slate-600 mb-6 min-h-[80px]"><?php echo $t['s3_d']; ?></p>
                    <div class="mt-auto">
                        <div class="w-full bg-[#0077b6] text-white py-3 rounded-xl font-semibold text-center hover:bg-[#023e8a] transition">
                            <?php echo $lang == 'uk' ? 'Переглянути' : 'View'; ?>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>