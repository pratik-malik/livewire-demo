<label class="switch cursor-pointer">
    <input type="checkbox" id="toggle" <?php
    $isDark = (isset($_COOKIE['color-theme']) && $_COOKIE['color-theme'] === 'dark') || (!isset($_COOKIE['color-theme']) && strpos($_SERVER['HTTP_SEC_CH_PREFERS_COLOR_SCHEME'] ?? '', 'dark') !== false);
    echo $isDark ? '' : 'checked';
    ?> />
    <span class="slider">
        <div class="moons-hole">
            <div class="moon-hole"></div>
            <div class="moon-hole"></div>
            <div class="moon-hole"></div>
        </div>
        <div class="black-clouds">
            <div class="black-cloud"></div>
            <div class="black-cloud"></div>
            <div class="black-cloud"></div>
        </div>
        <div class="clouds">
            <div class="cloud"></div>
            <div class="cloud"></div>
            <div class="cloud"></div>
            <div class="cloud"></div>
            <div class="cloud"></div>
            <div class="cloud"></div>
            <div class="cloud"></div>
        </div>
        <div class="stars">
            <svg class="star" viewBox="0 0 10 10">
                <path d="M 0 5 C 5 5,5 5 ,0 5 C 5 5 , 5 5 , 5 10 C 5 5 , 5 5 , 10 5 C 5 5 , 5 5 , 5 0 C 5 5,5 5 ,0 5 Z"></path>
            </svg>
            <svg class="star" viewBox="0 0 10 10">
                <path d="M 0 5 C 5 5,5 5 ,0 5 C 5 5 , 5 5 , 5 10 C 5 5 , 5 5 , 10 5 C 5 5 , 5 5 , 5 0 C 5 5,5 5 ,0 5 Z"></path>
            </svg>
            <svg class="star" viewBox="0 0 10 10">
                <path d="M 0 5 C 5 5,5 5 ,0 5 C 5 5 , 5 5 , 5 10 C 5 5 , 5 5 , 10 5 C 5 5 , 5 5 , 5 0 C 5 5,5 5 ,0 5 Z"></path>
            </svg>
            <svg class="star" viewBox="0 0 10 10">
                <path d="M 0 5 C 5 5,5 5 ,0 5 C 5 5 , 5 5 , 5 10 C 5 5 , 5 5 , 10 5 C 5 5 , 5 5 , 5 0 C 5 5,5 5 ,0 5 Z"></path>
            </svg>
            <svg class="star" viewBox="0 0 10 10">
                <path d="M 0 5 C 5 5,5 5 ,0 5 C 5 5 , 5 5 , 5 10 C 5 5 , 5 5 , 10 5 C 5 5 , 5 5 , 5 0 C 5 5,5 5 ,0 5 Z"></path>
            </svg>
        </div>
    </span>
</label>
