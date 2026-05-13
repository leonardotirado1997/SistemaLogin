<?php
/** @var string $logoClasses Classes CSS do marcador (ex.: "logo" ou "logo logo--sm") */
if (!isset($logoClasses)) {
    $logoClasses = 'logo';
}
?>
<span class="<?= htmlspecialchars($logoClasses, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
    <svg class="logo__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" focusable="false">
        <path fill="currentColor" d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 11v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-4.99zM6.5 16C5.67 16 5 15.33 5 14.5S5.67 13 6.5 13 8 13.67 8 14.5 7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
    </svg>
</span>
