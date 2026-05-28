<?php 
// Логіка визначення мови
$lang = isset($_GET['lang']) && $_GET['lang'] === 'en' ? 'en' : 'uk';

// Словник перекладів для сторінки будівництва
$translations = [
    'uk' => [
        'title' => 'Будівництво басейнів: від котловану до мрії — АкваБуд',
        'back' => '← На головну',
        'hero_h1' => 'Будівництво басейнів',
        'hero_tag' => 'Від котловану до ідеального оазису відпочинку',
        'hero_sub' => 'Дивіться, як народжується ваша мрія!',
        'hero_btn' => 'Подивитися етапи',
        'intro_h2' => 'Як народжується ідеальний басейн?',
        'intro_p' => 'Будівництво басейну — це справжнє мистецтво та інженерія. Від першого удару екскаватора до першого занурення у кристально чисту воду проходить 6–8 тижнів професійної роботи. Ми покажемо кожен етап, щоб ви могли уявити весь процес і відчути захоплення!',
        
        'step' => 'ЕТАП',
        's1_t' => 'Копання котловану',
        's1_d' => 'Все починається тут! Важка техніка приїжджає на ділянку і за 1–2 дні викопує ідеальну яму точно за проєктом. Це найвидовищніший момент: ваш майбутній оазис набуває перших обрисів!',
        
        's2_t' => 'Армування та монтаж комунікацій',
        's2_d' => 'Майстри створюють «скелет» басейну — потужний каркас з арматури. Одночасно прокладають всі труби, дренаж і електрику. Це основа міцності: басейн служитиме 50+ років без тріщин.',
        
        's3_t' => 'Заливка чаші бетоном',
        's3_d' => 'Магія! Спеціальною гарматою під тиском наносять шар бетону (шоткрит). Стіни та дно набувають ідеальної форми. Після застигання чаша стає монолітною та непробивною.',
        
        's4_t' => 'Оздоблення плиткою та мозаїкою',
        's4_d' => 'Басейн оживає! Після гідроізоляції майстри вкладають ефектну кераміку або скляну мозаїку. Тепер вода виглядає неймовірно чистою, а дно — як у 5-зірковому курорті.',
        
        's5_t' => 'Встановлення обладнання',
        's5_d' => 'Серце басейну: насоси, фільтри, нагрівачі, скиммери та підсвітка. Все монтується в технічному боксі — вода завжди буде кришталево чистою та теплою.',
        
        's6_t' => 'Заповнення та фінальне оформлення',
        's6_d' => 'Останній крок! Басейн наповнюється водою, проводиться тестування, додається терасна плитка та ландшафт. Тепер можна запрошувати гостей — ваш особистий рай готовий!',
        
        'cta_h2' => 'Хочете свій басейн саме таким?',
        'cta_p' => 'Звертайтеся до професіоналів — ми допоможемо втілити мрію в життя!'
    ],
    'en' => [
        'title' => 'Pool Construction: From Excavation to Dream — AquaBud',
        'back' => '← Back Home',
        'hero_h1' => 'Pool Construction',
        'hero_tag' => 'From excavation to the perfect holiday oasis',
        'hero_sub' => 'Watch your dream being born!',
        'hero_btn' => 'View Stages',
        'intro_h2' => 'How is a perfect pool born?',
        'intro_p' => 'Building a pool is true art and engineering. From the first excavator stroke to the first dive into crystal clear water, it takes 6–8 weeks of professional work. We will show you every stage so you can feel the excitement!',
        
        'step' => 'STAGE',
        's1_t' => 'Excavation',
        's1_d' => 'It all starts here! Heavy machinery arrives and digs the perfect hole exactly according to the project in 1–2 days. This is the most spectacular moment: your future oasis takes its first shape!',
        
        's2_t' => 'Reinforcement & Utilities',
        's2_d' => 'Craftsmen create the "skeleton" of the pool — a powerful frame made of rebar. Simultaneously, all pipes, drainage, and electricity are installed. This is the foundation of strength for 50+ years.',
        
        's3_t' => 'Concrete Pouring',
        's3_d' => 'Magic! A special pressure gun applies a layer of concrete (shotcrete). The walls and floor take on an ideal shape. After hardening, the basin becomes monolithic and impenetrable.',
        
        's4_t' => 'Tile & Mosaic Finishing',
        's4_d' => 'The pool comes to life! After waterproofing, masters lay spectacular ceramics or glass mosaics. Now the water looks incredibly clear, and the bottom — like a 5-star resort.',
        
        's5_t' => 'Equipment Installation',
        's5_d' => 'The heart of the pool: pumps, filters, heaters, skimmers, and lighting. Everything is mounted in a technical box — the water will always be crystal clear and warm.',
        
        's6_t' => 'Filling & Final Touches',
        's6_d' => 'The last step! The pool is filled with water, testing is conducted, terrace tiles and landscaping are added. Now you can invite guests — your personal paradise is ready!',
        
        'cta_h2' => 'Want your pool to be just like this?',
        'cta_p' => 'Contact the professionals — we will help bring your dream to life!'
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
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/her.jpg'); 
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

  <nav class="fixed top-0 w-full bg-slate-950/90 backdrop-blur-md z-50 py-4 shadow-lg">
    <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
      <a href="index.php?lang=<?php echo $lang; ?>" 
         class="bg-cyan-400 text-slate-950 px-5 py-2 rounded-full font-semibold hover:scale-105 transition flex items-center gap-2">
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
      <p class="text-3xl text-cyan-300 mb-8"><?php echo $t['hero_tag']; ?></p>
      <p class="text-xl max-w-2xl mx-auto"><?php echo $t['hero_sub']; ?></p>
      <a href="#steps" class="mt-10 inline-block bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-semibold px-10 py-5 rounded-full text-xl transition shadow-lg">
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
        <img src="images/etap1.jpg" alt="Excavation" class="w-full h-full object-cover"> 
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 01</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s1_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s1_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="images/etap2.jpg" alt="Structure" class="w-full h-full object-cover md:order-2"> 
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 02</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s2_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s2_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="images/etap3.jpg" alt="Concrete" class="w-full h-full object-cover"> 
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 03</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s3_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s3_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="images/etapp4.jpg" alt="Finishing" class="w-full h-full object-cover md:order-2"> 
        <div class="p-10 md:order-1">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 04</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s4_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s4_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="images/etap5.jpg" alt="Equipment" class="w-full h-full object-cover"> 
        <div class="p-10">
          <div class="text-cyan-400 text-sm tracking-widest mb-2"><?php echo $t['step']; ?> 05</div>
          <h2 class="text-5xl font-bold mb-6"><?php echo $t['s5_t']; ?></h2>
          <p class="text-xl leading-relaxed text-slate-300"><?php echo $t['s5_d']; ?></p>
        </div>
      </div>

      <div class="step-card grid md:grid-cols-2 gap-12 items-center bg-slate-900 rounded-3xl overflow-hidden">
        <img src="images/etap6.jpg" alt="Filling" class="w-full h-full object-cover md:order-2"> 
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