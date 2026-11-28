<header class="hero">
  <a class="mark-home" href="{{ home_url('/') }}" aria-label="Spiritually Advanced">
    <img class="mark" src="{{ \Illuminate\Support\Facades\Vite::asset('resources/images/mark.png') }}" alt="">
  </a>
  <p class="eyebrow">finally you made it</p>
  <h1>Spiritually Advanced</h1>
  <p class="lede">Cards for people that know the truth about the world.</p>

  @if (has_nav_menu('primary_navigation'))
    <nav class="nav-primary" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
      {!! wp_nav_menu(['theme_location' => 'primary_navigation', 'menu_class' => 'nav', 'echo' => false]) !!}
    </nav>
  @endif
</header>
