<div id="imageModal" class="hidden fixed inset-0 bg-black/95 z-[9999] items-center justify-center">
    <button onclick="closeModal()" class="absolute top-6 right-8 text-white text-6xl leading-none hover:text-gray-300 transition z-10">×</button>
    <img id="modalImage" class="max-w-[94%] max-h-[94vh] object-contain rounded-2xl">
    <button onclick="prevImage()" class="absolute left-6 md:left-10 text-white text-7xl font-light hover:text-gray-400 transition hidden md:block">‹</button>
    <button onclick="nextImage()" class="absolute right-6 md:right-10 text-white text-7xl font-light hover:text-gray-400 transition hidden md:block">›</button>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true, duration: 800 });

    // Calculator logic
    const lengthSlider = document.getElementById('length');
    const widthSlider = document.getElementById('width');
    const depthSlider = document.getElementById('depth');
    const typeSelect = document.getElementById('type');
    const priceEl = document.getElementById('price');

    function calculatePrice() {
        const length = parseFloat(lengthSlider.value);
        const width = parseFloat(widthSlider.value);
        const basePrice = parseFloat(typeSelect.value);
        let price = length * width * basePrice;
        priceEl.textContent = Math.round(price).toLocaleString('uk-UA');
    }

    lengthSlider.addEventListener('input', () => {
        document.getElementById('lengthVal').textContent = lengthSlider.value;
        calculatePrice();
    });
    widthSlider.addEventListener('input', () => {
        document.getElementById('widthVal').textContent = widthSlider.value;
        calculatePrice();
    });
    depthSlider.addEventListener('input', () => {
        document.getElementById('depthVal').textContent = depthSlider.value;
        calculatePrice();
    });
    typeSelect.addEventListener('change', calculatePrice);

    calculatePrice(); // initial calculation

    // Modal functions (you can expand later)
    function openModal(src) {
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
        document.getElementById('imageModal').classList.add('flex');
    }
    function closeModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('imageModal').classList.remove('flex');
    }
    function prevImage() { alert('Попереднє фото — додайте логіку'); }
    function nextImage() { alert('Наступне фото — додайте логіку'); }

    // Form function
    function openForm() {
        alert('Форма замовлення дзвінка — додайте свою модалку тут');
    }
</script>
<!-- Автоматичний слайдер фону Hero -->
<script>
// Автоматичний слайдер фону для Hero
const heroImages = [
    'images/service6.jpg',
    'images/hero-design.jpg',
    'images/hero-service.jpg',
    'images/pol1.jpg',
    'images/pol5.jpg',
    'images/new1.jpg',
    'images/pol6.jpg',     // додав ще одне твоє фото
    'images/card.jpg'      // можна додавати скільки завгодно
];

let currentIndex = 0;
const heroSlider = document.getElementById('hero-slider');

function changeHeroBackground() {
    heroSlider.style.backgroundImage = `url('${heroImages[currentIndex]}')`;
    currentIndex = (currentIndex + 1) % heroImages.length;
}

// Запуск слайдера
changeHeroBackground();           // показуємо перше зображення відразу
setInterval(changeHeroBackground, 6000); // змінюємо кожні 6 секунд
</script>
<!-- Модальне вікно "Замовити дзвінок" -->
<div id="callModal" class="hidden fixed inset-0 bg-black/70 z-[10000] flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 overflow-hidden">
        <div class="bg-gradient-to-r from-[#00b4db] to-[#0077b6] px-8 py-6 text-white">
            <h3 class="text-2xl font-bold"><?php echo $t['form_t']; ?></h3>
        </div>
        
        <div class="p-8">
            <form id="callForm" onsubmit="submitCallForm(event)">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo $t['form_n']; ?></label>
                        <input type="text" id="name" class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00b4db]" placeholder="<?php echo $t['form_n']; ?>" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo $t['form_p']; ?></label>
                        <input type="tel" id="phone" class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00b4db]" placeholder="+38 (___) ___-__-__" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2"><?php echo $t['form_c']; ?></label>
                        <textarea id="comment" rows="3" class="w-full px-5 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-[#00b4db]" placeholder="<?php echo $t['form_c']; ?>"></textarea>
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <button type="button" onclick="closeCallModal()" 
                            class="flex-1 py-4 text-gray-600 font-medium border border-gray-300 rounded-2xl hover:bg-gray-50">
                        <?php echo $t['form_cl']; ?>
                    </button>
                    <button type="submit" 
                            class="flex-1 py-4 bg-gradient-to-r from-[#00b4db] to-[#0077b6] text-white font-semibold rounded-2xl">
                        <?php echo $t['form_s']; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
// Відкриття модалки замовлення дзвінка
function openCallForm() {
    document.getElementById('callModal').classList.remove('hidden');
    document.getElementById('callModal').classList.add('flex');
    document.getElementById('name').focus();
}

function closeCallModal() {
    const modal = document.getElementById('callModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function submitCallForm(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value.trim();
    const phone = document.getElementById('phone').value.trim();
    
    if (name === '' || phone === '') {
        alert('<?php echo $t['js_err']; ?>');
        return;
    }

    // Поки що просто повідомлення (пізніше можна відправляти на сервер)
    alert('<?php echo $lang === "uk" ? "Дякуємо! Ми зв\'яжемося з вами найближчим часом." : "Thank you! We will contact you shortly."; ?>');
    
    document.getElementById('callForm').reset();
    closeCallModal();
}

// Закриття при кліку по фону
document.getElementById('callModal').addEventListener('click', function(e) {
    if (e.target === this) closeCallModal();
});
</script>
<!-- Модальне вікно для перегляду проектів -->
<div id="projectModal" class="hidden fixed inset-0 bg-black/95 z-[9999] flex items-center justify-center">
    <button onclick="closeProjectModal()" 
            class="absolute top-6 right-8 text-white text-6xl hover:text-gray-300 transition z-10">×</button>
    
    <button onclick="prevProject()" 
            class="absolute left-6 md:left-10 text-white text-7xl font-light hover:text-gray-400 transition hidden md:block">‹</button>
    
    <button onclick="nextProject()" 
            class="absolute right-6 md:right-10 text-white text-7xl font-light hover:text-gray-400 transition hidden md:block">›</button>
    
    <img id="modalProjectImage" 
         class="max-w-[92%] max-h-[92vh] object-contain rounded-2xl shadow-2xl" 
         alt="Проєкт басейну">
</div>
<script>
// Масив усіх зображень проектів (має співпадати з тим, що в PHP)
const projectImages = [
    'images/card2.jpg',
    'images/pool3.jpg',
    'images/pol1.jpg',
    'images/pol2.jpg',
    'images/new1.jpg',
    'images/pol5.jpg',
    'images/pol6.jpg',
    'images/card.jpg'
];

let currentProjectIndex = 0;

function openProjectModal(index) {
    currentProjectIndex = index;
    document.getElementById('modalProjectImage').src = projectImages[index];
    document.getElementById('projectModal').classList.remove('hidden');
    document.getElementById('projectModal').classList.add('flex');
}

function closeProjectModal() {
    const modal = document.getElementById('projectModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function prevProject() {
    currentProjectIndex = (currentProjectIndex - 1 + projectImages.length) % projectImages.length;
    document.getElementById('modalProjectImage').src = projectImages[currentProjectIndex];
}

function nextProject() {
    currentProjectIndex = (currentProjectIndex + 1) % projectImages.length;
    document.getElementById('modalProjectImage').src = projectImages[currentProjectIndex];
}

// Закриття при кліку по фону
document.getElementById('projectModal').addEventListener('click', function(e) {
    if (e.target === this) closeProjectModal();
});

// Закриття по клавіші ESC
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") {
        closeProjectModal();
    }
});
</script>
<script>
// Анімація лічильників
function animateCounter(id, target, duration = 2000, suffix = '') {
    const element = document.getElementById(id);
    let start = 0;
    const increment = target / (duration / 16); // ~60fps
    
    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            start = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(start) + suffix;
    }, 16);
}

// Запуск анімації, коли секція з'являється в полі зору
function startStatsAnimation() {
    animateCounter('years', 10);
    animateCounter('projectsCount', 250, 2200, '+');
    animateCounter('clients', 180, 2000, '+');
    animateCounter('cities', 25);
}

// Запустити анімацію при прокручуванні до секції
const statsSection = document.getElementById('stats');
if (statsSection) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startStatsAnimation();
                observer.disconnect(); // запустити лише один раз
            }
        });
    }, { threshold: 0.5 });
    
    observer.observe(statsSection);
}
</script>
<!-- Нижня панель з хвилею -->
<div class="relative w-full leading-[0] overflow-hidden">
    <svg class="relative block w-full h-[40px] md:h-[60px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,0 C300,40 900,40 1200,0 L1200,120 L0,120 Z" fill="#003d91"></path>
    </svg>
</div>

<footer class="bg-[#003d91] pb-8 text-center text-white">
    <div class="pt-4"> <div class="container mx-auto px-4">
            <h3 class="text-xl font-bold mb-1">АкваБуд &copy; 2026</h3>
            <p class="text-base opacity-90 mb-4">Виконавець: Журавель Т.І.</p>
            
            <div class="h-[1px] bg-white/10 w-1/4 mx-auto mb-4"></div>
            
            <p class="text-xs opacity-50">
                Всі права захищено. Професійне будівництво басейнів під ключ в Україні.
            </p>
        </div>
    </div>
</footer>
</body>
</html>