<?php
/*
 * member_card.php
 * Prints one member. js/members.js builds the same card for AJAX results.
 */

/* Text of the button for each hello status. */
const HELLO_BUTTONS = [
    'none'      => 'Say hi',
    'received'  => 'Say hi back',
    'sent'      => 'Take back hi',
    'connected' => 'Take back hi',
];

function shared_text(int $count): string
{
    if ($count === 0) {
        return 'Nothing in common yet';
    }
    return $count === 1 ? '1 shared interest' : $count . ' shared interests';
}

function print_member_card(array $member, array $me): void
{
    $shared = count($member['shared']);
    $facts = $member['age'] . ' years old' . ($member['city'] !== '' ? ', ' . $member['city'] : '');
    ?>
        <li class="member">
          <div class="overlap overlap-<?= min($shared, 4) ?>">
            <span class="circle me"><?= e(mb_strtoupper(mb_substr($me['full_name'], 0, 1))) ?></span><span class="circle them"><?= e($member['initial']) ?></span>
          </div>
          <div class="member-text">
            <h3><?= e($member['name']) ?></h3>
            <p class="facts"><?= e($facts) ?>. Looking for: <?= e(strtolower($member['goalText'])) ?></p>
<?php if ($member['bio'] !== ''): ?>
            <p><?= e($member['bio']) ?></p>
<?php endif; ?>
            <p class="shared-count"><?= shared_text($shared) ?></p>
<?php if ($member['shared'] || $member['other']): ?>
            <ul class="tags">
<?php foreach ($member['shared'] as $name): ?>
              <li class="shared"><?= e($name) ?></li>
<?php endforeach; ?>
<?php foreach ($member['other'] as $name): ?>
              <li><?= e($name) ?></li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
          </div>
          <div class="member-action">
            <button type="button" class="hello <?= $member['status'] ?>" value="<?= $member['id'] ?>"><?= HELLO_BUTTONS[$member['status']] ?></button>
            <p class="hello-message"><?php if ($member['email'] !== ''): ?>You both said hi. Write to <a href="mailto:<?= e($member['email']) ?>"><?= e($member['email']) ?></a><?php elseif ($member['status'] === 'sent'): ?>Hi sent. You will see their email if they say hi back.<?php endif; ?></p>
          </div>
        </li>
<?php
}
