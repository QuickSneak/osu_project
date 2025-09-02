<?php
include 'db.php';
session_start();
include 'check_remember_me.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>osu! Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
        <div id="menu">
            <img id="closeBtn" src="images/cross.png" alt="">
            <a href="#hero">Home</a>
            <hr>
            <a href="#peppy">peppy</a>
            <hr>
            <a href="#versions">Versions</a>
            <hr>
            <a href="#pp">PP (performance points)</a>
            <hr>
            <a href="#players">Players</a>
            <hr>
            <a href="#articles">Articles</a>
        </div>
        <nav id="topbar">
            <img class="small" id="nightModeToggle" src="images/night-mode - Copy.png" alt="">
            <a class="pc" href="#hero">Home</a>
            <a class="pc" href="#peppy">peppy</a>
            <a class="pc" href="#versions">Versions</a>
            <a class="pc" href="#pp">PP</a>
            <a class="pc" href="#players">Players</a>
            <a class="pc" href="#articles">Articles</a>
            <a class="pc" href="#footer">Contact</a>
            
            <img class="small mobile" id="menuBtn" src="images/more - Copy.png" alt="">

            <div class="user-menu-container">
                <div class="dropdown">
                    <img 
                    id="userImage"
                    src="images/user.png"
                    alt="User menu"
                    class="small user-profile"
                    <?php if (isset($_SESSION['id_utilizator'])): ?>
                        data-bs-toggle="dropdown" aria-expanded="false"
                    <?php else: ?>
                        data-bs-toggle="modal" data-bs-target="#authModal"
                    <?php endif; ?>
                    >

                    <?php if (isset($_SESSION['id_utilizator'])): ?>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userImage">
                            <li><h6 class="dropdown-header">Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if ($_SESSION['rol'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="admin-pannel.php">Admin Panel</a></li>
                            <?php elseif ($_SESSION['rol'] === 'editor'): ?>
                                <li><a class="dropdown-item" href="editor-articles.php">My Editor Articles</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="my-articles.php">My Articles</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" id="logoutBtn">Logout</a></li>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <div class="modal fade" id="authModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="loginForm">
                        <form id="loginFormSubmit" action="">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="username" placeholder="Username" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Passwprd" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>
                                    <input type="checkbox" name="remember_me"> Remember Me
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-link" id="switchToRegister">Not a member of the cult? Pledge your life here</button>
                            <button type="button" class="btn btn-link" id="switchToForgotPassword">Forgot Password?</button>

                        </div>
                    </div>

                    <div id="registerForm" style="display: none;">
                        <form id="registerFormSubmit">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="username" placeholder="Username" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn btn-cuccess w-100"></button>
                        </form>
                        <button type="button" class="btn btn-link" id="switchToLogin">Already part of the cult? Identify yourself here
                        </button>
                    </div>

                    <div id="forgotPasswordForm" style="display:none;">
                        <p>Enter your email address and we'll send you a link to reset your password.</p>
                        <form id="forgotPassword">
                            <div class="form-group mb-3">
                                <input class="form-control" type="email" name="email" placeholder="Email:" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Reset Link</button>
                        </form>
                        <div class="mt-3">
                            <button type="button" class="btn btn-link" id="switchToLogin2">Back to Login</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <main>
        <section id="hero">
            <header>
                <h1 class="size2">Click the <br>Circles!</h1>
            </header>
            <div>
                <img class="herologo" src="images/osulogo.png" alt="">
                <p>Feel the beat, master the rhythm – Osu! awaits!</p>
                <p>Tap to the melody, thrive in the challenge.</p>
            </div>
        </section>
        <section id="peppy">
            <img class="rounded" src="images/peppy.png" alt="">
            <h1 class="size1">THE CREATOR - Dean Herbert "peppy"</h1>
            <p>"peppy" (stylised with a lowercase p) is the online alias of Dean Herbert who is the creator of the
                osu!
                project and its primary developer.</p>
            <p>"I made games when i was a kid (had one published on a shareware cd). made tools for other games over
                the
                years. worked for an ebook ecommerce company (maintained a monolithic j2ee system and eventually
                migrated it to .net, amongst other stuff).</p>
        </section>
        <section id="versions">
            <h1 class="size3">Two Versions? <br>The More the <br>Merrier!</h1>
            <div id="twologos">
                <div>
                    <img id="stableLogo" class="twologos hoverable" src="images/osulogo.png" alt="">
                    <p>stable</p>
                </div>
                <div>
                    <img id="lazerLogo" class="twologos hoverable" src="images/osulogo.png" alt="">
                    <p>lazer</p>
                </div>
            </div>


            <p>"Stable" and "Lazer" are two distinct versions of the popular rhythm game "osu!" developed by Dean
                "peppy" Herbert. Over the years, osu! has grown into a popular rhythm game with a dedicated
                community of
                players and creators.</p>
            <p class="versionInfo" id="stableInfo">It was written in C# on the .NET Framework, and was released for
                Microsoft
                Windows on 16
                September 2007. The game has throughout the years been ported to macOS, Linux, Android and iOS.</p>
            <p class="versionInfo" id="lazerInfo">osu!lazer is an open source rewrite of the original game client.
                It is
                intended to replace
                the current stable client once it gains user acceptance. New features to the game are no longer
                being
                added to the stable client; new development is focused on osu!lazer.</p>
            <hr>
        </section>
        <section id="pp">

            <h1 class="size2">PP</h1>
            <h2 class="size1">(performance points)<br>The "perfect" scoring system</h2>
            <p>It aims to shift the focus of skill progression from the amount of time played to an actual
                representation of the player's skill.</p>

            <div class="scroll">
                <div class="images-txt"><img class="small-medium light" src="images/aim.png" alt="">
                    <img class="small-medium dark" src="images/aim - Copy.png" alt="">
                    <p>aim</p>
                </div>

                <p>Aim is a core value that considers how difficult it is to consistently hit consecutive notes in a
                    beatmap.
                </p>
            </div>
            <div class="seconds scroll">

                <p>Speed is a core value that considers the rate at which a beatmap presents elements for a play.
                </p>
                <div class="images-txt"><img class="light deadline" src="images/deadline.png" alt="">
                    <img class="dark deadline" src="images/deadline - Copy.png" alt="">
                    <p>speed</p>
                </div>

            </div>
            <div class="scroll">
                <div class="images-txt"><img class="small-medium light" src="images/accuracy.png" alt="">
                    <img class="small-medium dark" src="images/accuracy - Copy.png" alt="">
                    <p>acc%</p>
                </div>

                <p>Accuracy is a percent measure of a player's ability to hit hit objects on-time.</p>
            </div>
            <div class="seconds scroll">
                <p>Strain is a core value that considers how many times, and for how long, a player is subjected to
                    high
                    intensity sections within a particular beatmap.</p>
                <div class="images-txt"><img class="small-medium light" src="images/strong.png" alt="">
                    <img class="small-medium dark" src="images/strong - Copy.png" alt="">
                    <p>strain</p>
                </div>
            </div>

            <p style="margin-bottom: 0.5em;">FORMULA</p>
            <p style="background-color: #B4C5E4; border-radius: 10px; display: inline-block;width:40vw;">Total pp =
                p *
                0.95^(n-1)</p>
        </section>
        <section id="players">
            <hr>
            <h1 class="size3">OSU Nr.1 Players</h1>
            <hr>
            <div id="mrekk">
                <div class="playerStats">
                    <img class="medium rounded" src="images/mrekk.png" alt="">
                    <pre>pp: 26893
Play time: 101d 8h 24m
Medals: 100
                    </pre>
                </div>
                <h2 class="size1">MREKK</h2>
                <p>Mrekk, previously known as mReKk, sakamata1, rushia1, is an Australian osu!standard player that
                    is
                    currently the #1
                    player on global rankings. He joined on December 13, 2015 under the name EliteBrandon365. He is
                    best
                    known for his
                    aiming skill, speed and his many plays worth 1000pp or more.</p>
                <a href="https://www.youtube.com/watch?v=o3-TolnxBQE" target="_blank"><img src="images/mrekkplay.jpg"
                        alt=""></a>
                <hr>
            </div>
            <div id="whitecat">
                <div class="playerStats">
                    <img class="medium rounded" src="images/whitecat.png" alt="">
                    <pre>pp: 19,845
Play time: 37d 3h 39m
Medals: 50
                    </pre>
                </div>
                <h2 class="size1">WHITECAT</h2>
                <p>WhiteCat is a German osu!standard player who is known for being versatile at jumps. He joined
                    osu! on
                    June 9, 2014. Due to a badly timed ban, he was accused of cheating and got banned after
                    suspicion.
                    He was unbanned around three years later and got the #1 spot on the pp leaderboard in just about
                    a
                    month.</p>
                <a href="https://www.youtube.com/watch?v=AXOBMpSpsPU" target="_blank"><img src="images/whitecatplay.jpg"
                        alt=""></a>
                <hr>
            </div>
            <div id="chocomint">
                <div class="playerStats">
                    <img class="medium rounded" src="images/chocomint.png" alt="">
                    <pre>pp: 18,099
Play time: 67d 20h 52m
Medals: 63
                    </pre>
                </div>
                <h2 class="size1">CHOCOMINT</h2>
                <p>Shigetora, better known online as chocomint and formerly as Cookiezi, is a famous South Korean
                    osu!standard player. He
                    is widely regarded as the most influential osu! player of all time.</p>
                <a href="https://www.youtube.com/watch?v=Y6QKlDYCSXs" target="_blank"><img
                        src="images/chocomintplay.jpg" alt=""></a>
            </div>
        </section>
<?php
    // Fetch articole publicate pentru carusel
$carousel_stmt = $pdo->prepare("
    SELECT a.id_articol, a.titlu, a.continut,
           (SELECT cale_fisier FROM imagini_articole 
            WHERE id_articol = a.id_articol AND este_principal = 1 
            LIMIT 1) as featured_image 
    FROM articole a 
    WHERE a.status = 'publicat' 
    ORDER BY a.data_creare DESC 
    LIMIT 10
");
$carousel_stmt->execute();
$published_articles = $carousel_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="articles" class="article-section">
    <div class="container">
        <h2 style="text-align: center;" >Latest Articles</h2>
        <?php if ($published_articles): ?>
            <div class="carousel-container">
                <div class="carousel-wrapper">
                    <button class="carousel-btn carousel-prev">‹</button>
                    
                    <div class="carousel-track-container">
                        <div class="carousel-track" id="carouselTrack">
                            <?php foreach ($published_articles as $index => $article): ?>
                                <div class="carousel-slide <?= $index === 0 ? 'active' : '' ?>" 
                                    data-article-id="<?= $article['id_articol'] ?>">
                                    <div class="article-card">
                                        <?php if ($article['featured_image']): ?>
                                            <img src="<?= htmlspecialchars($article['featured_image']) ?>" 
                                                 alt="<?= htmlspecialchars($article['titlu']) ?>"
                                                 class="article-image">
                                        <?php else: ?>
                                            <div class="no-image">
                                                <span>No Image</span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="article-info">
                                            <h3><?= htmlspecialchars($article['titlu']) ?></h3>
                                            <p class="article-excerpt">
                                                <?= htmlspecialchars(substr(strip_tags($article['continut']), 0, 120)) ?>...
                                            </p>
                                            <span class="read-more">Read More →</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <button class="carousel-btn carousel-next">›</button>
                </div>
                
                <div class="carousel-indicators">
                    <?php for ($i = 0; $i < count($published_articles); $i++): ?>
                        <span class="indicator <?= $i === 0 ? 'active' : '' ?>"></span>
                    <?php endfor; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="no-articles">
                <p>No articles have been published yet. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Pass PHP variables to JS before external file loads
    const totalSlides = <?= count($published_articles) ?>;
</script>

        </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>    
    <script src="js/index.js"></script>
    <?php include 'includes/footer.php'; ?>
</body>

</html>