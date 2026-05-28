<?php 
// Логіка визначення мови
$lang = isset($_GET['lang']) && $_GET['lang'] === 'en' ? 'en' : 'uk';

// Словник перекладів для сторінки дизайну
$translations = [
    'uk' => [
        'title' => 'Дизайн басейнів та 3D-візуалізація — АкваБуд',
        'back' => '← На головну',
        'hero_h1' => 'Дизайн басейнів',
        'hero_tags' => 'та 3D-візуалізація',
        'hero_desc' => 'Від першої ідеї до фотореалістичного 3D-рендеру — побачте, як ваша мрія оживає ще до початку будівництва',
        'hero_btn' => 'Подивитися етапи дизайну',
        'intro_h2' => 'Як ми створюємо ідеальний дизайн басейну?',
        'intro_p' => 'Сучасний дизайн басейну — це гармонія архітектури, ландшафту та ваших побажань. Ми покажемо весь шлях від першого ескізу до фінальної фотореалістичної візуалізації.',
        
        'step' => 'ЕТАП',
        's1_t' => 'Обмір ділянки та бриф',
        's1_d' => 'Виїзд на об’єкт, точні заміри, вивчення рельєфу, сонячної сторони та ваших побажань. Формуємо технічне завдання для дизайну.',
        
        's2_t' => 'Ескізи та концепції',
        's2_d' => 'Створюємо кілька стилістичних варіантів басейну, сходів, водних елементів та зон відпочинку. Ви обираєте напрямок, який найбільше відгукується.',
        
        's3_t' => '3D-моделювання',
        's3_d' => 'Перетворюємо затверджений ескіз у точну тривимірну модель з урахуванням усіх розмірів, глибин і матеріалів.',
        
        's4_t' => 'Фотореалістична 3D-візуалізація',
        's4_d' => 'Опрацьовуємо матеріали, відображення води, природне та штучне освітлення. Ви отримуєте зображення, які майже не відрізняються від реальних фотографій.',
        
        's5_t' => 'Внесення правок та фіналізація',
        's5_d' => 'Переглядаєте рендери, вносите зауваження. Ми швидко коригуємо форму, колір, матеріали чи ландшафт до повного узгодження.',
        
        's6_t' => 'Робоча документація',
        's6_d' => 'Готуємо всі необхідні креслення, специфікації матеріалів та рекомендації для будівельної бригади. Тепер ваш басейн можна впевнено будувати.',
        
        'cta_h2' => 'Хочете побачити свій басейн ще до будівництва?',
        'cta_p' => 'Замовте професійний дизайн та 3D-візуалізацію'
    ],
    'en' => [
        'title' => 'Pool Design & 3D Visualization — AquaBud',
        'back' => '← Back Home',
        'hero_h1' => 'Pool Design',
        'hero_tags' => '& 3D Visualization',
        'hero_desc' => 'From the first idea to a photorealistic 3D render — see your dream come to life before construction begins',
        'hero_btn' => 'View Design Steps',
        'intro_h2' => 'How do we create the perfect pool design?',
        'intro_p' => 'Modern pool design is a harmony of architecture, landscape, and your wishes. We show the entire journey from the first sketch to the final photorealistic visualization.',
        
        'step' => 'STEP',
        's1_t' => 'Site Survey & Briefing',
        's1_d' => 'On-site visit, precise measurements, studying the landscape, sun positions, and your preferences. We form a technical task for the design.',
        
        's2_t' => 'Sketches & Concepts',
        's2_d' => 'We create several stylistic options for the pool, stairs, water features, and lounge areas. You choose the direction that resonates most.',
        
        's3_t' => '3D Modeling',
        's3_d' => 'We transform the approved sketch into an accurate 3D model, considering all dimensions, depths, and materials.',
        
        's4_t' => 'Photorealistic 3D Rendering',
        's4_d' => 'We work on materials, water reflections, natural and artificial lighting. You get images that look almost indistinguishable from real photos.',
        
        's5_t' => 'Revision & Finalization',
        's5_d' => 'You review the renders and provide feedback. We quickly adjust shapes, colors, materials, or landscaping until it is perfectly approved.',
        
        's6_t' => 'Technical Documentation',
        's6_d' => 'We prepare all necessary blueprints, material specifications, and recommendations for the construction crew. Now your pool is ready to be built.',
        
        'cta_h2' => 'Want to see your pool before it’s built?',
        'cta_p' => 'Order professional design and 3D visualization'
    ]
];

$t = $translations[$lang];
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $t['title']; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: system-ui, sans-serif; }
    .hero-bg { 
      background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), 
                  url('./images/hero-design.jpg'); 
      background-size: cover; 
      background-position: center;
    }
    .step-card { transition: all 0.4s; }
    .step-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1); }
    .lang-btn { opacity: 0.6; transition: 0.3s; }
    .lang-btn.active { opacity: 1; font-weight: bold; color: #22d3ee; }
  </style>
</head>
<body class="bg-slate-950 text-white">

  <nav class="fixed top-0 w-full bg-slate-950/90 backdrop-blur-md z-50 py-4">
    <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
      
      <a href="index.php?lang=<?php echo $lang; ?>" 
         class="bg-cyan-400 text-slate-950 px-6 py-2.5 rounded-full font-semibold hover:scale-105 transition flex items-center gap-2">
        <?php echo $t['back']; ?>
      </a>

      <div class="flex gap-4 text-sm font-bold">
          <a href="?lang=uk" class="lang-btn <?php echo $lang == 'uk' ? 'active' : ''; ?>">UA</a>
          <a href="?lang=en" class="lang-btn <?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
      </div>
    </div>
  </nav>

  <section class="hero-bg h-screen flex items-center justify-center text-center relative">
    <div class="max-w-4xl px-6">
      <h1 class="text-6xl md:text-7xl font-bold leading-tight mb-6"><?php echo $t['hero_h1']; ?></h1>
      <p class="text-4xl text-cyan-300 mb-6"><?php echo $t['hero_tags']; ?></p>
      <p class="text-2xl max-w-3xl mx-auto text-slate-200"><?php echo $t['hero_desc']; ?></p>
      <a href="#steps" class="mt-12 inline-block bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-semibold px-10 py-5 rounded-full text-xl transition">
        <?php echo $t['hero_btn']; ?>
      </a>
    </div>
  </section>

  <section class="max-w-4xl mx-auto px-6 py-20 text-center">
    <h2 class="text-5xl font-light mb-8"><?php echo $t['intro_h2']; ?></h2>
    <p class="text-2xl leading-relaxed text-slate-300"><?php echo $t['intro_p']; ?></p>
  </section>

  <section id="steps" class="max-w-6xl mx-auto px-6 pb-20">
    <div class="space-y-24">

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/design1.jpg" alt="Site Survey" class="w-full h-full object-cover">
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 01</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s1_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s1_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/design2.jpg" alt="Concepts" class="w-full h-full object-cover md:order-2">
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 02</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s2_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s2_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/design3.jpg" alt="3D Modeling" class="w-full h-full object-cover">
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 03</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s3_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s3_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/design4.jpg" alt="Visualization" class="w-full h-full object-cover md:order-2">
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 04</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s4_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s4_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/design5.jpg" alt="Revisions" class="w-full h-full object-cover">
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 05</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s5_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s5_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/design6.jpg" alt="Technical Documentation" class="w-full h-full object-cover md:order-2">
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 06</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s6_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s6_d']; ?></p>
        </div>
      </div>

    </div>
  </section>

  <section class="bg-gradient-to-r from-cyan-900 to-slate-900 py-20 text-center">
    <div class="max-w-3xl mx-auto px-6">
      <h2 class="text-5xl font-bold mb-6"><?php echo $t['cta_h2']; ?></h2>
      <p class="text-2xl mb-10"><?php echo $t['cta_p']; ?></p>
    </div>
  </section>

</body>
</html>