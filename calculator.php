<section id="cost-calculation" class="py-20 bg-[#f0f9ff]">
    <div class="max-w-4xl mx-auto px-8">
        <h2 class="text-4xl font-bold text-center mb-12 text-[#023e8a]">
            <?php echo $t['calc_t']; ?>
        </h2>
        <div class="bg-white p-10 rounded-3xl shadow-xl">
            <div class="grid md:grid-cols-2 gap-10">
                <div>
                    <label class="block font-semibold mb-2">
                        <?php echo $t['calc_l']; ?>: <span id="lengthVal">10</span> м
                    </label>
                    <input type="range" id="length" min="2" max="20" value="10" class="w-full">
                </div>
                <div>
                    <label class="block font-semibold mb-2">
                        <?php echo $t['calc_w']; ?>: <span id="widthVal">5</span> м
                    </label>
                    <input type="range" id="width" min="2" max="10" value="5" class="w-full">
                </div>
                <div>
                    <label class="block font-semibold mb-2">
                        <?php echo $t['calc_d']; ?>: <span id="depthVal">1.5</span> м
                    </label>
                    <input type="range" id="depth" min="1" max="3" step="0.5" value="1.5" class="w-full">
                </div>
                <div>
                    <label class="block font-semibold mb-2"><?php echo $t['calc_type']; ?></label>
                    <select id="type" class="w-full px-5 py-3 border rounded-2xl">
                        <option value="8000"><?php echo $t['type_std']; ?></option>
                        <option value="10000"><?php echo $t['type_heat']; ?></option>
                        <option value="13000"><?php echo $t['type_inf']; ?></option>
                        <option value="11000"><?php echo $t['type_flow']; ?></option>
                    </select>
                </div>
            </div>
            <div class="mt-12 text-center text-3xl font-bold text-[#023e8a]">
                <?php echo $t['calc_res']; ?>
                <span id="price" class="text-[#00b4db] text-4xl ml-2">0</span> грн
            </div>
        </div>
    </div>
</section>