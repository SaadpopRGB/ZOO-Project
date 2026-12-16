<?php
$accessibilityImagePath = basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) === 'User'
    ? '../Images/accessibilityIcon.png'
    : 'Images/accessibilityIcon.png';
?>
<button id="accessibility-button" type="button" aria-label="Open accessibility options" title="Accessibility options" aria-controls="accessibility-panel" aria-expanded="false">
    <img src="<?= htmlspecialchars($accessibilityImagePath, ENT_QUOTES, 'UTF-8') ?>" alt="">
</button>

<section id="accessibility-panel" class="accessibility-panel" role="region" aria-labelledby="accessibility-title" hidden>
    <div class="accessibility-panel-header">
        <h2 id="accessibility-title">Accessibility</h2>
        <button id="close-accessibility" class="close-accessibility" type="button" aria-label="Close accessibility options">&times;</button>
    </div>
    <p>Choose the display options that work best for you.</p>
    <div class="accessibility-controls">
        <button id="text-size-button" type="button" aria-pressed="false">Larger text</button>
        <button id="contrast-button" type="button" aria-pressed="false">High contrast</button>
        <button id="small-text-button" type="button" aria-pressed="false">Smaller text</button>
    </div>
</section>
