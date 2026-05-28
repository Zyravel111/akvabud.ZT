<section id="projects" class="py-28 bg-[#f0f9ff]">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-5xl font-bold text-[#023e8a]"><?php echo $t['prj_t']; ?></h2>
            <p class="text-xl text-slate-500 mt-3"><?php echo $t['prj_s']; ?></p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php
            $projectImages = [
                'card2.jpg',     
                'pool3.jpg',    
                'pol1.jpg',         
                'pol2.jpg',         
                'new1.jpg',         
                'pol5.jpg',         
                'pol6.jpg',        
                'card.jpg'          
            ];
           

            foreach ($projectImages as $index => $img): 
                $imagePath = "images/" . $img;
            ?>
            <div onclick="openProjectModal(<?php echo $index; ?>)" 
                 class="group relative cursor-pointer overflow-hidden rounded-3xl shadow-xl hover:shadow-2xl transition-all">
                
                <div class="overflow-hidden rounded-3xl">
                    <img src="<?php echo $imagePath; ?>" 
                         alt="Проєкт басейну" 
                         class="w-full h-[280px] object-cover transition-transform duration-700 group-hover:scale-105">
                </div>
                
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all flex items-end p-5">
                    <p class="text-white text-sm font-medium">Проєкт басейну</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>