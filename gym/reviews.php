<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Fitness Center - Reviews</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }

        /* Review Section */
        .review-section {
            text-align: center;
            padding: 50px 20px;
            background-color: #ffffff;
            overflow: hidden;
        }

        .review-title {
            font-size: 2.5rem;
            color:rgb(232, 26, 26);
            margin-bottom: 30px;
            letter-spacing: 2px;
        }

        .review-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: nowrap;
            transition: transform 0.5s ease-in-out;
        }

        .review-card {
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 300px;
            text-align: center;
            opacity: 0; /* Initially hidden for animation */
            transform: translateY(20px); /* Slide up effect */
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .review-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .review-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

        .review-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solidrgb(232, 26, 26);
        }

        .review-name {
            font-size: 1.2rem;
            color:rgb(232, 26, 26);
            margin-bottom: 10px;
        }

        .review-text {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .review-stars {
            font-size: 1.2rem;
            color: #FFD700;
        }
    </style>
</head>
<body>
    <section class="review-section">
        <h1 class="review-title">FitZone Fitness Center Reviews</h1>
        <div class="review-container" id="reviewContainer">
            <div class="review-card">
                <img src="https://via.placeholder.com/100" alt="Reviewer Image" class="review-image">
                <h3 class="review-name">John Doe</h3>
                <p class="review-text">"FitZone has transformed my fitness journey! The trainers are highly professional, and the environment is motivating. Highly recommended!"</p>
                <div class="review-stars">⭐⭐⭐⭐⭐</div>
            </div>
            <div class="review-card">
                <img src="https://via.placeholder.com/100" alt="Reviewer Image" class="review-image">
                <h3 class="review-name">Jane Smith</h3>
                <p class="review-text">"I’ve been a member for over a year now, and I couldn’t be happier. The equipment is top-notch, and the classes are fantastic."</p>
                <div class="review-stars">⭐⭐⭐⭐⭐</div>
            </div>
            <div class="review-card">
                <img src="https://via.placeholder.com/100" alt="Reviewer Image" class="review-image">
                <h3 class="review-name">Alex Johnson</h3>
                <p class="review-text">"Great place to work out! The staff is friendly, and I love the personalized training plans. Worth every penny."</p>
                <div class="review-stars">⭐⭐⭐⭐⭐</div>
            </div>
            <div class="review-card">
                <img src="https://via.placeholder.com/100" alt="Reviewer Image" class="review-image">
                <h3 class="review-name">Sarah Connor</h3>
                <p class="review-text">"The fitness programs here are amazing. I’ve reached all my goals thanks to the dedicated trainers."</p>
                <div class="review-stars">⭐⭐⭐⭐⭐</div>
            </div>
        </div>
    </section>

    <script>
        // Fade-in Animation on Scroll
        const reviewCards = document.querySelectorAll('.review-card');

        const revealCards = () => {
            const triggerBottom = window.innerHeight / 1.2;

            reviewCards.forEach(card => {
                const cardTop = card.getBoundingClientRect().top;

                if (cardTop < triggerBottom) {
                    card.classList.add('visible');
                } else {
                    card.classList.remove('visible');
                }
            });
        };

        window.addEventListener('scroll', revealCards);

        // Auto-Scroll Animation for Reviews
        const reviewContainer = document.getElementById('reviewContainer');
        let scrollPosition = 0;

        const autoScroll = () => {
            scrollPosition += 1;
            if (scrollPosition >= reviewContainer.scrollWidth / 2) {
                scrollPosition = 0;
            }
            reviewContainer.style.transform = `translateX(-${scrollPosition}px)`;
        };

        setInterval(autoScroll, 20); // Adjust the speed as needed
    </script>
</body>
</html>
