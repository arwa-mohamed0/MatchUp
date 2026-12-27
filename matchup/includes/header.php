<?php
/*
 * header.php
 * Top of every page. Before including it, a page sets:
 *   $pageTitle  text for the browser tab
 *   $scripts    list of files from the js folder (optional)
 */
$user = current_user();
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$flash = take_flash();

$links = $user
    ? ['dashboard.php' => 'Dashboard', 'discover.php' => 'Discover', 'matches.php' => 'Matches',
       'explore.php' => 'Explore', 'profile.php' => 'My profile', 'settings.php' => 'Settings']
    : ['index.php' => 'Home', 'explore.php' => 'Explore', 'login.php' => 'Log in', 'signup.php' => 'Sign up'];

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="MatchUp helps you meet people who like the same things you do." />
  <meta name="csrf-token" content="<?= csrf_token() ?>" />
  <title><?= e($pageTitle) ?> | MatchUp</title>
  <link rel="icon" type="image/svg+xml" href="images/logo.svg" />
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <link rel="stylesheet" type="text/css" href="css/responsive.css" />
<?php foreach (array_merge(['menu.js'], $scripts ?? []) as $script): ?>
  <script type="text/javascript" src="js/<?= e($script) ?>" defer="defer"></script>
<?php endforeach; ?>
</head>
<body>
  <div id="skip"><a href="#content">Skip to content</a></div>

  <div id="header">
    <div class="container">
      <a id="brand" href="<?= $user ? 'dashboard.php' : 'index.php' ?>"><img src="images/logo.svg" alt="" width="44" height="28" /> MatchUp</a>
      <button type="button" id="menu-button">Menu</button>
      <ul id="menu">
<?php foreach ($links as $page => $label): ?>
        <li><a href="<?= $page ?>"<?= $page === $currentPage ? ' class="current"' : '' ?>><?= $label ?></a></li>
<?php endforeach; ?>
<?php if ($user): ?>
        <li>
          <form action="logout.php" method="post">
            <div><?= csrf_field() ?><button type="submit" class="link-button">Log out</button></div>
          </form>
        </li>
<?php endif; ?>
      </ul>
    </div>
  </div>

  <div id="content" class="container">
<?php if ($flash !== ''): ?>
    <p class="notice"><?= e($flash) ?></p>
<?php endif; ?>
