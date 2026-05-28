<?php 
// Логіка визначення мови
$lang = isset($_GET['lang']) && $_GET['lang'] === 'en' ? 'en' : 'uk';

// Словник перекладів для сторінки обслуговування
$translations = [
    'uk' => [
        'title' => 'Обслуговування, чистка та ремонт басейнів — АкваБуд',
        'back' => '← На головну',
        'hero_h1' => 'Обслуговування басейнів',
        'hero_tags' => 'Чистка • Догляд • Ремонт',
        'hero_desc' => 'Професійний сервіс, який зберігає ваш басейн у ідеальному стані цілий рік',
        'hero_btn' => 'Подивитися етапи обслуговування',
        'intro_h2' => 'Як ми підтримуємо ваш басейн у ідеальному стані?',
        'intro_p' => 'Регулярне професійне обслуговування басейну — це не просто бажання, а необхідність. Воно дозволяє уникнути дорогого ремонту, продовжує термін служби обладнання, підтримує кристально чисту та безпечну воду. Наші спеціалісти виконують весь комплекс робіт — від щоденного догляду до складних ремонтних робіт.',
        
        'step' => 'ЕТАП',
        's1_t' => 'Комплексний огляд басейну',
        's1_d' => 'Кожне обслуговування починається з ретельного огляду. Майстер перевіряє стан чаші басейну, шви, плитку, обладнання, систему фільтрації, насоси, автоматику, підводне освітлення та якість води. Виявляються приховані проблеми, які можуть призвести до дорогого ремонту в майбутньому.',
        
        's2_t' => 'Чистка чаші та поверхні води',
        's2_d' => 'Виконується механічна чистка дна та стін басейну за допомогою спеціальних пилососів і щіток. Видаляється листя, пісок, донний осад, водорості та вапняний наліт. Також проводиться чистка скиммерів, водяних ліній і бортиків.',
        
        's3_t' => 'Балансування та хімія води',
        's3_d' => 'Ми вимірюємо основні показники води (pH, хлор, лужність, жорсткість) за допомогою професійного обладнання. Потім коригуємо хімічний баланс. Правильно збалансована вода — це комфорт для купання та захист обладнання від корозії.',
        
        's4_t' => 'Обслуговування фільтрів та обладнання',
        's4_d' => 'Проводимо промивання або заміну фільтруючого наповнювача, перевірку роботи насосів, скиммерів, донних зливів, протитокових систем та автоматики. Вчасно виявлені несправності дозволяють уникнути поломок.',
        
        's5_t' => 'Дрібний ремонт та усунення протікань',
        's5_d' => 'Виконуємо локальний ремонт тріщин у чаші, відновлення гідроізоляції, заміну пошкодженої плитки, герметизацію швів. Також усуваємо протікання в трубопроводах. Якісний ремонт на ранніх стадіях рятує ваш бюджет.',
        
        's6_t' => 'Звіт та рекомендації',
        's6_d' => 'Після завершення робіт ми надаємо детальний звіт про стан басейну та виконані роботи. Також складаємо індивідуальні рекомендації щодо подальшого догляду та частоти обслуговування.',
        
        'cta_h2' => 'Хочете, щоб ваш басейн завжди був чистим і справним?',
        'cta_p' => 'Довірте обслуговування професіоналам. Ми забезпечимо ідеальний стан вашого басейну протягом усього року.'
    ],
    'en' => [
        'title' => 'Pool Maintenance, Cleaning & Repair — AquaBud',
        'back' => '← Back Home',
        'hero_h1' => 'Pool Maintenance',
        'hero_tags' => 'Cleaning • Care • Repair',
        'hero_desc' => 'Professional service that keeps your pool in perfect condition all year round',
        'hero_btn' => 'View Maintenance Steps',
        'intro_h2' => 'How do we keep your pool in perfect condition?',
        'intro_p' => 'Regular professional pool maintenance is not just a wish, but a necessity. It helps avoid expensive repairs, extends equipment life, and maintains crystal clear, safe water. Our specialists perform a full range of works — from daily care to complex repairs.',
        
        'step' => 'STEP',
        's1_t' => 'Comprehensive Pool Inspection',
        's1_d' => 'Every service begins with a thorough inspection. The technician checks the basin condition, seams, tiles, equipment, filtration system, pumps, automation, lighting, and water quality. Hidden issues are identified before they become costly.',
        
        's2_t' => 'Basin & Surface Cleaning',
        's2_d' => 'Mechanical cleaning of the floor and walls using professional vacuums and brushes. We remove leaves, sand, sediment, algae, and limescale. Skimmers, water lines, and edges are also cleaned thoroughly.',
        
        's3_t' => 'Water Balancing & Chemistry',
        's3_d' => 'We measure key water parameters (pH, chlorine, alkalinity, hardness) using professional tools. Then we adjust the chemical balance. Balanced water ensures swimming comfort and protects equipment from corrosion.',
        
        's4_t' => 'Filters & Equipment Maintenance',
        's4_d' => 'We perform backwashing or replacement of filter media, check pumps, skimmers, main drains, counter-flow systems, and automation. Timely maintenance prevents major breakdowns.',
        
        's5_t' => 'Minor Repairs & Leak Fixing',
        's5_d' => 'Local repair of cracks, waterproofing restoration, tile replacement, and joint sealing. We also fix leaks in pipes and equipment. Quality repairs at early stages save your budget.',
        
        's6_t' => 'Report & Recommendations',
        's6_d' => 'After finishing, we provide a detailed report on the pool state and works performed. We also create individual recommendations for further care and maintenance frequency.',
        
        'cta_h2' => 'Want your pool to always be clean and functional?',
        'cta_p' => 'Leave the maintenance to professionals. We will ensure your pool stays in perfect shape throughout the year.'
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
                  url('./images/hero-service.jpg'); 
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
        <img src="./images/service1.jpg" alt="Inspection" class="w-full h-full object-cover">
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 01</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s1_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s1_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/service2.jpg" alt="Cleaning" class="w-full h-full object-cover md:order-2">
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 02</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s2_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s2_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/service3.jpg" alt="Chemistry" class="w-full h-full object-cover">
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 03</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s3_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s3_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/service4.jpg" alt="Equipment" class="w-full h-full object-cover md:order-2">
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 04</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s4_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s4_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/service5.jpg" alt="Repair" class="w-full h-full object-cover">
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 05</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s5_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s5_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="./images/service6.jpg" alt="Report" class="w-full h-full object-cover md:order-2">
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