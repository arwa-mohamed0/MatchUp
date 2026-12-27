<?php
/*
 * form_parts.php
 * Form pieces used by more than one page (sign up, profile, settings).
 */

/* Error text under a field. JavaScript writes into the same element. */
function print_error(string $field, array $errors): void
{
    echo '<span class="error" id="' . $field . '-error">' . e($errors[$field] ?? '') . '</span>';
}

function print_goal_choices(string $selected, array $errors): void
{
    ?>
        <fieldset id="goal-group">
          <legend>What are you looking for?</legend>
<?php foreach (GOALS as $value => $label): ?>
          <label class="choice" for="goal-<?= $value ?>"><input type="radio" name="looking_for" id="goal-<?= $value ?>" value="<?= $value ?>"<?= $value === $selected ? ' checked="checked"' : '' ?> /> <span><?= $label ?></span></label>
<?php endforeach; ?>
          <?php print_error('looking_for', $errors); ?>

        </fieldset>
<?php
}

function print_interest_choices(array $selectedIds, array $errors): void
{
    ?>
        <fieldset id="interest-group">
          <legend>Your interests</legend>
          <p class="hint">Choose at least one. This is how we find people for you.</p>
          <div>
<?php foreach (get_interests() as $interest): ?>
            <label class="choice" for="interest-<?= $interest['id'] ?>"><input type="checkbox" name="interests[]" id="interest-<?= $interest['id'] ?>" value="<?= $interest['id'] ?>"<?= in_array((int) $interest['id'], $selectedIds, true) ? ' checked="checked"' : '' ?> /> <span><?= e($interest['name']) ?></span></label>
<?php endforeach; ?>
          </div>
          <?php print_error('interests', $errors); ?>

        </fieldset>
<?php
}
