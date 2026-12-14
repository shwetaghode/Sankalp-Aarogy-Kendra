<!doctype html>
<html lang="mr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>आरोग्य केंद्र - बीपी व शुगर माहिती</title>
  <style>
    /* === बेसिक रीसेट === */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html,body { height:100%; font-family: "Segoe UI", Roboto, Noto Sans, Arial, sans-serif; color:#0f172a; background:#f7fafc; }
    a { color: inherit; text-decoration: none; }

    /* === हेडर / नेव्ह === */
    .header { background: linear-gradient(90deg,#0ea5a4,#06b6d4); color: #fff; padding: 18px 20px; box-shadow: 0 3px 8px rgba(2,6,23,0.08); position: sticky; top:0; z-index:100; }
    .container { max-width:1100px; margin:0 auto; }
    .nav { display:flex; align-items:center; justify-content:space-between; gap:10px; }
    .brand { display:flex; align-items:center; gap:12px; font-weight:700; font-size:18px; }
    .brand .logo { width:44px; height:44px; background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; border-radius:10px; font-weight:800; }
    .menu { display:flex; gap:14px; align-items:center; }
    .menu a { padding:8px 12px; border-radius:8px; transition: background .14s; }
    .menu a:hover { background: rgba(255,255,255,0.12); }

    .cta { background:#fff; color:#06b6d4; padding:8px 12px; border-radius:8px; font-weight:600; }
    .cta:hover { transform: translateY(-2px); box-shadow:0 6px 12px rgba(6,182,212,0.12); }

    /* === हीरो === */
    .hero { padding:36px 20px; }
    .hero-grid { display:grid; grid-template-columns: 1fr; gap:20px; align-items:center; max-width:1100px; margin:0 auto; }
    .hero-card { background:#fff; padding:22px; border-radius:12px; box-shadow: 0 6px 18px rgba(2,6,23,0.06); }
    .hero-title { font-size:22px; font-weight:700; margin-bottom:8px; color:#073244; }
    .lead { color:#334155; line-height:1.6; }

    /* === सेक्शन कार्ड्स === */
    .grid { display:grid; grid-template-columns: 1fr; gap:18px; margin-top:18px; }
    .cols-2 { grid-template-columns: 1fr 320px; }
    .cards { display:grid; gap:14px; grid-template-columns: repeat(auto-fill,minmax(260px,1fr)); }

    .card { background:#fff; padding:18px; border-radius:10px; box-shadow: 0 6px 16px rgba(2,6,23,0.04); }
    .card h3 { margin-bottom:8px; font-size:16px; color:#064e3b; }
    .muted { color:#475569; font-size:14px; line-height:1.6; }

    /* bullets */
    ul.tips { margin-top:8px; padding-left:18px; color:#094; }
    ul.tips li { margin:8px 0; color:#334155; }

    /* footer */
    footer { margin-top:28px; padding:16px 20px; background:transparent; color:#334155; text-align:center; font-size:14px; }

    /* responsive */
    @media(min-width:880px){
      .hero-grid { grid-template-columns: 1fr 360px; }
      .grid.cols-2 { grid-template-columns: 1fr 320px; gap:20px; }
      .menu { gap:18px; }
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="container nav">
      <div class="brand">
        <div class="logo">आर</div>
        <div>
          <div style="font-size:15px">आरोग्य केंद्र</div>
          <div style="font-size:12px; opacity:0.9">बीपी · शुगर माहिती व नोंदणी</div>
        </div>
      </div>

      <nav class="menu" aria-label="मुख्य नेव्हिगेशन">
        <a href="#home">होम</a>
        <a href="#bp">बीपी (Blood Pressure)</a>
        <a href="#sugar">शुगर (Diabetes)</a>
        <a href="#diet">आहार</a>
        <a href="#care">काळजी</a>
        <!-- बदलायला हवाय तर येथे आपल्या रजिस्ट्रेशन पेजचा URL द्या -->
        <a class="cta" href="registration.html" id="regBtn">रुग्ण नोंदणी</a>
      </nav>
    </div>
  </header>

  <main class="hero">
    <div class="hero-grid container">
      <section class="hero-card" id="home" aria-labelledby="homeTitle">
        <h1 id="homeTitle" class="hero-title">बीपी आणि शुगर — माहिती, आहार आणि काळजी</h1>
        <p class="lead">हा पेज आरोग्य केंद्रातील कर्मचाऱ्यांना लक्षात ठेवून बनवला आहे — इथे साधी, समजण्यास सोपी माहिती आणि वापरासाठी त्वरित टिप्स मिळतील. रुग्णांच्या तपशीलांसाठी नोंदणी बटण वापरा.</p>
        <div style="margin-top:12px;">
          <strong>त्वरित सूचना:</strong>
          <ul class="tips">
            <li>रुग्णांचे व्यक्तिगत माहिती फक्त अधिकृत रजिस्ट्रेशन फॉर्मवर सेव्ह करा.</li>
            <li>जर रुग्णाला तातडीची स्थिती (chest pain, severe breathlessness) असेल तर त्वरित प्राथमिक उपचार / रेफर करा.</li>
          </ul>
        </div>
      </section>

      <aside class="hero-card" aria-labelledby="contactTitle">
        <h2 id="contactTitle" style="font-size:16px; margin-bottom:8px;">आरोग्य केंद्र संपर्क</h2>
        <p class="muted"><strong>पत्ता:</strong> तुमचा केंद्राचा पत्ता येथे लिहा</p>
        <p class="muted"><strong>फोन:</strong> ०xx-xxxxxxx</p>
        <p class="muted"><strong>ईमेल:</strong> info@yourclinic.example</p>
      </aside>
    </div>

    <!-- मुख्य माहिती विभाग -->
    <div class="container grid cols-2" style="margin-top:18px;">
      <section class="card" id="bp" aria-labelledby="bpTitle">
        <h3 id="bpTitle">बीपी (Blood Pressure) — ओळख आणि स्तर</h3>
        <p class="muted">बीपी म्हणजे रक्त प्रवाहावर धमनींच्या भिंतींवर पडणारा दाब. सामान्यतः दोन संख्या दिल्या जातात — सिस्टोलिक (वरील) आणि डायस्टोलिक (खालचा).</p>

        <div style="margin-top:10px;">
          <strong>बीपी चे सामान्य स्तर (साधारण):</strong>
          <ul class="tips">
            <li>सामान्य: 120/80 mmHg पेक्षा कमी</li>
            <li>उच्च रक्तदाब (हायपरटेन्शन): सतत ≥ 140/90 mmHg</li>
            <li>प्रेहायपरटेन्शन: सिस्टोलिक 120–139 किंवा डायस्टोलिक 80–89</li>
          </ul>
        </div>

        <div style="margin-top:10px;">
          <strong>लक्षणे (लक्ष ठेवा):</strong>
          <p class="muted">काही लोकांना लक्षणे नसेल; काहींना डोकेदुखी, धुकटा पाझर, चक्कर येणे किंवा थकवा जाणवू शकतो.</p>
        </div>

        <div style="margin-top:10px;">
          <strong>तत्काळ कृती (मेडिकल इमरजन्सी):</strong>
          <p class="muted">बेहद उच्च बीपी असताना (उदा. 180/120 किंवा त्याहून जास्त) किंवा अंगदुखी, बोलण्यात अडचण, उजव्या/डाव्या बाजूची सुन्नता — ताबडतोब रुग्णाला रुग्णालयाकडे रेफर करा.</p>
        </div>
      </section>

      <aside class="card" id="bpTips" aria-labelledby="bpTipsTitle">
        <h3 id="bpTipsTitle">बीपी साठी रोजचे टिप्स</h3>
        <ul class="tips">
          <li>नियमित व्यायाम करा — चालणे, जलद चालणे (30 मिनिटे, आठवड्यातून 5 दिवस योग्य).</li>
          <li>मीठाचे सेवन कमी करा — प्रक्रिया केलेले अन्न टाळा.</li>
          <li>तणाव कमी करण्याचे तंत्र (योग, प्राणायाम, श्वासोच्छ्वास) वापरा.</li>
          <li>नियमित बीपी चेक करा आणि औषध वेळेवर घ्या (डॉक्टरच्या सल्ल्यानुसार).</li>
        </ul>
      </aside>
    </div>

    <!-- शुगर सेक्शन -->
    <div class="container" style="margin-top:18px;">
      <section class="card" id="sugar" aria-labelledby="sugarTitle">
        <h3 id="sugarTitle">शुगर (Diabetes) — माहिती</h3>
        <p class="muted">नियंत्रित नसलेली शुगर शरीरातील अनेक अवयवांना हानी पोहोचवू शकते. शुगरचे मुख्य प्रकार — Type 1 व Type 2; आणि Gestational Diabetes (गर्भावस्थेदरम्यान) असते.</p>

        <div style="margin-top:10px;">
          <strong>डायग्नोस्टिक मापदंड (साधारणदृष्ट्या):</strong>
          <ul class="tips">
            <li>फास्टिंग ब्लड ग्लुकोज ≥ 126 mg/dL (दोन वेगळ्या विशिष्ट चाचणीत)</li>
            <li>HbA1c ≥ 6.5% (डॉक्टरच्या संदर्भानुसार)</li>
            <li>रँडम ब्लड साखर ≥ 200 mg/dL आणि डायबेटिक लक्षणे</li>
          </ul>
        </div>

        <div style="margin-top:10px;">
          <strong>लक्षणे:</strong>
          <p class="muted">अधिक तह, वारंवार मूत्र, धुसकट दृष्टी, जखम मंद गळणे किंवा कमी ऊर्जा येणे.</p>
        </div>
      </section>
    </div>

    <!-- आहार व काळजी -->
    <div class="container" style="margin-top:18px;">
      <div class="cards">
        <article class="card" id="diet">
          <h3>आहाराचे मार्गदर्शन (BP व शुगर दोघांसाठी)</h3>
          <p class="muted">सामान्यतः संतुलित आहार, कमी प्रक्रिया केलेले अन्न आणि योग्य प्रमाणात कार्ब्स सेवन हा मुख्य आधार आहे.</p>
          <ul class="tips">
            <li>संतुलित प्लेट: अर्धा भाजी/फळे, चतुर्थांश धान्य/रोटी, चतुर्थांश प्रथिने (दूध/डाळ/मांस).</li>
            <li>पूर्ण धान्य (brown rice, whole wheat), कमी साखर आणि कमी तुप/तेल.</li>
            <li>फळे परंतु प्रमाणात — फळांतील साखर लक्षात ठेवा.</li>
            <li>नमक कमी करा; ताजे अन्न जास्त वापरा, प्रक्रिया केलेले साखरयुक्त पदार्थ कमी करा.</li>
          </ul>
        </article>

        <article class="card" id="care">
          <h3>दैनंदिन काळजी आणि जीवनशैली</h3>
          <p class="muted">नियम, निरीक्षण आणि आरोग्यसेवकांशी नियमित संपर्क हे महत्त्वाचे आहेत.</p>
          <ul class="tips">
            <li>रुग्णाने आपले औषध वेळेवर घ्यावे आणि डॉक्टरांना फॉलो-अपसाठी पहावं.</li>
            <li>रोज ग्लुकोज किंवा बीपी मॉनिटरिंग लागू असल्यास नोंद ठेवा — दिनांक व वेळाशी.</li>
            <li>वजन नियंत्रित ठेवा; धूम्रपान व मद्यपान टाळा.</li>
            <li>पायांची काळजी घ्या — जखमा दिसल्या की त्वरीत तपासणी करा (डायाबेटिक रुग्णांसाठी महत्त्वाचे).</li>
          </ul>
        </article>
      </div>
    </div>

    <!-- साधे FAQ -->
    <div class="container" style="margin-top:18px;">
      <section class="card" aria-labelledby="faqTitle">
        <h3 id="faqTitle">सामान्य प्रश्न (FAQ)</h3>
        <p class="muted"><strong>Q:</strong> औषधे विसरले तर काय करायचं?<br/>
        <strong>A:</strong> एकदा विसरले तर जास्त वेळ न झाल्यास लवकर घ्यावे; पण दिलेल्या वेळेपासून खूप वेळ झाला असेल तर डबल डोस घेऊ नका — डॉक्टरांचा सल्ला घ्या.</p>

        <p class="muted" style="margin-top:8px;"><strong>Q:</strong> दररोज किती वेळेचा व्यायाम हवा?<br/>
        <strong>A:</strong> साधारण 30 मिनिटे प्रति दिवस मध्यम अॅक्टिव्हिटी (चालणे/सायकलिंग) — आठवड्यातून 5 दिवस उत्तम.</p>
      </section>
    </div>

  </main>

  <footer>
    © <span id="year"></span> आरोग्य केंद्र · सर्व हक्क राखीव · हा पेज कर्मचाऱ्यांसाठी माहिती उद्देशाने
  </footer>

  <script>
    // वर्ष auto set
    document.getElementById('year').textContent = new Date().getFullYear();

    // सॉफ्ट-स्क्रोलिंग (नेव्ह लिंकसाठी)
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
      a.addEventListener('click', function(e){
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target) target.scrollIntoView({behavior:'smooth', block:'start'});
      });
    });

    // रजिस्ट्रेशन बटण: जर तुम्हाला बाह्य पेजवर link करायचे असेल तर href बदलून द्या
    // Example: document.getElementById('regBtn').href = '/patients/register.php';
  </script>
</body>
</html>