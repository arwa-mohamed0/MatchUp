<?php
/* index.php - Home page: what MatchUp is and how to start. */
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Meet people who like what you like';
require __DIR__ . '/includes/header.php';
?>
    <div id="hero">
      <div id="hero-text">
        <h1>Meet people who like what you like</h1>
        <p>Pick your interests. MatchUp shows you who shares them, whether you want new friends or a date.</p>
        <p>
<?php if ($user): ?>
          <a class="button" href="dashboard.php">Go to your dashboard</a>
<?php else: ?>
          <a class="button" href="signup.php">Create an account</a>
          <a class="button quiet" href="explore.php">Explore interests</a>
<?php endif; ?>
        </p>
      </div>
      <!-- Two people, and what they have in common -->
      <div id="venn">
        <div class="side left"><h2>You</h2><ul><li>Gaming</li><li>Travel</li></ul></div>
        <div class="side right"><h2>Salma</h2><ul><li>Series</li><li>Baking</li></ul></div>
        <div id="venn-middle"><ul><li>Anime</li><li>Cooking</li><li>Reading</li></ul></div>
      </div>
    </div>

    <div class="section" id="about">
      <h2>How it works</h2>
      <ol id="steps">
        <li><h3>Choose your interests</h3><p>Football, anime, baking, whatever you enjoy. Change them any time.</p></li>
        <li><h3>See who shares them</h3><p>People with the most in common with you come first. No swiping.</p></li>
        <li><h3>Say hi</h3><p>When you have both said hi, you see each other's email and can start talking.</p></li>
      </ol>
    </div>

    <div class="section">
      <h2>Why we made it</h2>
      <p class="reading">It is hard to meet people when you are new to a city or a university, and most apps start from photos. MatchUp starts from the things you like, so you already have something to talk about.</p>
    </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
