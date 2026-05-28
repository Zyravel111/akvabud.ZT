<section class="py-24 bg-[#f0f9ff]">
    <div class="max-w-7xl mx-auto px-8">
        <h2 class="text-4xl font-bold text-center text-[#023e8a] mb-16">
            <?php echo $t['map_t']; ?>
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-stretch">
            
            <!-- КОНТАКТИ -->
            <div class="bg-white p-10 rounded-3xl shadow-xl hover:shadow-2xl transition duration-500 flex flex-col justify-between">
                <div>
                    <h3 class="text-2xl font-bold mb-8 text-[#023e8a]">
                        <?php echo $t['contacts']; ?>
                    </h3>
                    
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-10 h-10 bg-[#bae6fd] rounded-2xl flex items-center justify-center text-[#0369a1] flex-shrink-0">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <div class="font-medium text-lg">+38 (067) 123-45-67</div>
                            <div class="text-sm text-slate-500">Для замовлення та консультацій</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-10 h-10 bg-[#bae6fd] rounded-2xl flex items-center justify-center text-[#0369a1] flex-shrink-0">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <div class="font-medium text-lg">info@aquabud.ua</div>
                            <div class="text-sm text-slate-500">Електронна пошта</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-10 h-10 bg-[#bae6fd] rounded-2xl flex items-center justify-center text-[#0369a1] flex-shrink-0">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <div class="font-medium text-lg">Київ, вул. Басейна, 12</div>
                            <div class="text-sm text-slate-500">Офіс та шоу-рум</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 bg-[#bae6fd] rounded-2xl flex items-center justify-center text-[#0369a1] flex-shrink-0">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="font-medium text-lg">Пн–Пт: 09:00 – 19:00</div>
                            <div class="text-sm text-slate-500">Сб: 10:00 – 16:00</div>
                        </div>
                    </div>
                </div>
                
                <a href="https://www.google.com/maps/dir/?api=1&destination=50.442,30.523" 
   target="_blank" rel="noopener"
   class="mt-auto inline-flex items-center justify-center gap-3 bg-[#0077b6] hover:bg-[#023e8a] text-white font-semibold py-4 px-8 rounded-2xl transition-all duration-300">
    <i class="fas fa-directions"></i>
    <?php echo $t['route']; ?>
</a>
            </div>
            
            <!-- Тут можна додати Google Maps iframe -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <iframe src="https://www.google.com/maps/embed?pb=YOUR_MAP_LINK_HERE" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>