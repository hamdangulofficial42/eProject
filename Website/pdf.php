<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['fname']) ? true : false;
$book_id = isset($_GET['id']) ? $_GET['id'] : '1'; 
$current_page = "pdf.php?id=" . $book_id;  
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    .essay-slider-section { 
        padding: 80px 0; 
        background-color: #f6f2f0f5; 
    }
    
    .slider-main-title { 
        font-weight: 800; font-size: 42px; text-align: center; 
        margin-bottom: 10px; color: #222; text-transform: uppercase; letter-spacing: 1px;
    }
    
    .slider-sub-title {
        text-align: center; color: #D27D56; font-weight: 600; 
        margin-bottom: 50px; display: block;
    }

    .swiper { 
        width: 100%; 
        max-width: 850px; 
        padding-bottom: 20px; 
        overflow: hidden; 
    }

    .swiper-slide { 
        background: #fff; 
        padding: 60px; 
        border-radius: 4px; 
        box-shadow: 0 15px 50px rgba(0,0,0,0.08); 
        border: 1px solid #eee; 
        min-height: 550px; 
        display: flex;
        flex-direction: column;
        position: relative;
        box-sizing: border-box;
    }

    .essay-content h3 {
        font-family: 'Playfair Display', serif;
        font-weight: 700; font-size: 28px; color: #D27D56;
        margin-bottom: 25px; border-bottom: 2px solid #f1f1f1;
        padding-bottom: 15px; text-align: center;
    }

    .essay-content p { 
        font-family: 'Georgia', serif; line-height: 2; 
        color: #444; font-size: 18px; text-align: justify; margin-bottom: 20px;
    }

    /* Navigation Buttons with Orange Hover */
    .swiper-button-next, .swiper-button-prev { 
        color: #000 !important; 
        background: rgba(255,255,255,0.9);
        width: 55px;
        height: 55px;
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .swiper-button-next:hover, .swiper-button-prev:hover { 
        color: #D27D56 !important; 
        background: #fff;
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(210, 125, 86, 0.3);
    }

    .swiper-button-next::after, .swiper-button-prev::after { font-size: 22px; font-weight: bold; }

    /* Hide Pagination */
    .swiper-pagination { display: none !important; }

    #loginPopup {
        display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.85); z-index: 10000; justify-content: center; align-items: center;
        backdrop-filter: blur(5px);
    }
    .popup-card { 
        background: #fff; padding: 50px; border-radius: 20px; text-align: center; 
        max-width: 500px; border-top: 8px solid #D27D56; box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    .btn-login { 
        display: inline-block; background: #D27D56; color: #fff !important; 
        padding: 15px 40px; border-radius: 50px; text-decoration: none; 
        margin-top: 25px; font-weight: 700; transition: 0.3s;
    }
</style>

<section class="essay-slider-section">
    <div class="container">
        <h2 class="slider-main-title">Book<span style="color: #D27D56;">Reader</span></h2>
        <span class="slider-sub-title" style="color: #000;">Explore the premium content below</span>

        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                
                <?php for($i=1; $i<=3; $i++): ?>
                <div class="swiper-slide">
                    <div class="essay-content">
                        <h3>Page <?= $i ?></h3>
                        <p>Romeo and Juliet is a famous tragedy written by William Shakespeare. The story is about two young lovers, Romeo Montague and Juliet Capulet, whose families are bitter enemies. Despite the hatred between their families, Romeo and Juliet fall deeply in love and secretly get married. Their happiness does not last long, as misunderstandings and bad luck lead to tragic events. Romeo believes Juliet is dead and takes his own life, and when Juliet wakes and finds Romeo dead, she also dies. Their deaths finally bring peace between the two families, showing the dangers of hatred and the power of love.</p>
                        <p>Romeo and Juliet is a tragic love story by William Shakespeare about two young lovers from rival families. Their secret marriage, misunderstandings, and fate lead to their deaths, which finally bring peace between their families and show the destructive power of hatred. Romeo and Juliet is a tragic love story about two young lovers from enemy families whose secret love leads to misunderstandings, sacrifice, and death, ending their families’ hatred.</p>
                    </div>
                </div>
                <?php endfor; ?>

                <?php if($isLoggedIn): ?>
                    <?php for($i=4; $i<=8; $i++): ?>
                    <div class="swiper-slide">
                        <div class="essay-content">
                            <h3>Page <?= $i ?>: Advanced Knowledge</h3>
                            <p>Romeo and Juliet is a famous tragedy written by William Shakespeare. The story is about two young lovers, Romeo Montague and Juliet Capulet, whose families are bitter enemies. Despite the hatred between their families, Romeo and Juliet fall deeply in love and secretly get married. Their happiness does not last long, as misunderstandings and bad luck lead to tragic events. Romeo believes Juliet is dead and takes his own life, and when Juliet wakes and finds Romeo dead, she also dies. Their deaths finally bring peace between the two families, showing the dangers of hatred and the power of love.Romeo and Juliet is a tragic love story by William Shakespeare about two young lovers from rival families. Their secret marriage, misunderstandings, and fate lead to their deaths, which finally bring peace between their families and show the destructive power of hatred.
                       Romeo and Juliet is a tragic love story about two young lovers from enemy families whose secret love leads to misunderstandings, sacrifice, and death, ending their families’ hatred.</p>
                        </div>
                    </div>
                    <?php endfor; ?>
                <?php else: ?>
                    <div class="swiper-slide" style="background: #fdf2ed; border: 2px dashed #D27D56;">
                        <div class="essay-content text-center" style="margin-top: 80px;">
                            <h3 style="border:none;">Premium Content Locked</h3>
                            <p>Aage ke 5 pages parhne ke liye login karna lazmi hai.</p>
                            <button onclick="openPopup()" class="btn-login">UNLOCK FULL BOOK</button>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<div id="loginPopup">
    <div class="popup-card">
        <h2 style="color:#D27D56;">Join Our Readers</h2>
        <p>To continue reading the next 5 pages, please sign in.</p>
        <a href="login.php?return=<?= urlencode($current_page) ?>" class="btn-login">LOG IN TO CONTINUE</a>
        <br><br>
        <span onclick="closePopup()" style="cursor:pointer; color: #999; font-weight: 600;"><u>Close</u></span>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var userLoggedIn = <?= json_encode($isLoggedIn) ?>;
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 0,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        grabCursor: true,
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        on: {
            slideChange: function () {
                if (!userLoggedIn && this.activeIndex === 3) {
                    openPopup();
                }
            },
        },
    });

    function openPopup() {
        document.getElementById('loginPopup').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closePopup() {
        document.getElementById('loginPopup').style.display = 'none';
        document.body.style.overflow = 'auto';
        swiper.slideTo(2); 
    }
</script>