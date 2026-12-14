<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>मुख्य पान | संकल्प आरोग्य केंद्र</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(rgba(0, 60, 255, 0.3), rgba(0, 60, 255, 0.3)), url('hospital-bg.jpg') no-repeat center center/cover;
            color: white;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        .hero p {
            font-size: 1.3rem;
        }
        .feature-box {
            transition: 0.3s;
        }
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body style="background-color:#f7f9fc;">

<?php include('navbar.php'); ?>

<!-- 🏥 Hero Section -->
<section class="hero">
    <div class="container">
        <h1>संकल्प आरोग्य केंद्रात आपले स्वागत आहे</h1>
        <p class="mt-3">आपले आरोग्य आमचे ध्येय 🌿</p>
        <a href="register.php" class="btn btn-light btn-lg mt-4">रुग्ण नोंदणी करा</a>
    </div>
</section>

<!-- 💠 About Section -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="text-primary mb-4">आमच्याबद्दल</h2>
        <p class="lead mb-5">
            संकल्प आरोग्य केंद्र हे एक विश्वासार्ह आरोग्य केंद्र आहे जे रुग्णांना उत्तम सेवा, सल्ला आणि उपचार प्रदान करते.
            आम्ही बी.पी., शुगर आणि इतर आजारांवर तज्ज्ञ सल्ला देतो.
        </p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-box p-4 border-0 shadow-sm">
                    <h4 class="text-primary">🩺 डॉक्टर सल्ला</h4>
                    <p>अनुभवी डॉक्टरांकडून योग्य सल्ला आणि उपचार.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-box p-4 border-0 shadow-sm">
                    <h4 class="text-primary">💊 औषध व्यवस्थापन</h4>
                    <p>नियमित औषध व आरोग्य तपासणीसाठी योग्य मार्गदर्शन.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-box p-4 border-0 shadow-sm">
                    <h4 class="text-primary">📋 रुग्ण नोंदणी</h4>
                    <p>सोप्या प्रक्रियेत रुग्ण नोंदणी व प्रोफाइल व्यवस्थापन.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 📞 Contact Info -->
<section class="bg-primary text-white text-center py-4">
    <div class="container">
        <h4>संपर्कासाठी: 📞 9876543210 | 📧 info@sankalparogya.com</h4>
        <p>पत्ता: संकल्प हॉस्पिटल रोड, पुणे, महाराष्ट्र</p>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <small>© <?= date("Y") ?> संकल्प आरोग्य केंद्र. सर्व हक्क राखीव.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
