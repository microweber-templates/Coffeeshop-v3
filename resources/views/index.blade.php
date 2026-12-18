@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Libre+Baskerville:400,700|Source+Sans+3:400,600,700&display=swap">
<style>
    body.Coffeeshop .navigation-holder,
    body.Coffeeshop .footer-background { display: none !important; }
    .cafe-page, .cafe-page * { box-sizing: border-box; }
    .cafe-page { background: #fff; color: #2b2b2b; font-family: "Source Sans 3", "Segoe UI", sans-serif; overflow-x: clip; }
    .cafe-page h1, .cafe-page h2, .cafe-page h3, .cafe-page p, .cafe-page a, .cafe-page li, .cafe-page button, .cafe-page input, .cafe-page label { font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .cafe-page h1, .cafe-page h2, .cafe-page h3 { font-family: "Libre Baskerville", Georgia, serif; color: #2b2b2b; }
    .cafe-page p, .cafe-page li { color: #2b2b2b; }
    .cafe-page a { color: #986b46; text-decoration: none; }
    .cafe-wrap { width: min(1080px, calc(100% - 40px)); margin: 0 auto; }
    .cafe-header { background: #fff; position: relative; }
    .cafe-bar { display: flex; align-items: center; justify-content: space-between; min-height: 86px; gap: 16px; flex-wrap: nowrap; }
    .cafe-page a.cafe-word { color: #986b46; font-family: "Source Sans 3", "Segoe UI", sans-serif; font-size: 24px; font-weight: 700; flex: 0 0 auto; }
    .cafe-menu-input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .cafe-toggle { display: none; width: 42px; height: 42px; align-items: center; justify-content: center; flex-direction: column; gap: 5px; cursor: pointer; }
    .cafe-toggle span { display: block; width: 22px; height: 2px; background: #986b46; }
    .cafe-nav { display: flex; gap: 22px; list-style: none; margin: 0; padding: 0; flex-wrap: nowrap; }
    .cafe-page .cafe-nav a { color: #986b46; font-size: 16px; white-space: nowrap; }
    .cafe-page .cafe-nav a.cafe-here { color: #986b46; font-weight: 700; text-decoration: underline; }
    .cafe-hero { min-height: calc(100vh - 86px); background: #4a3428 center / cover no-repeat; }
    .cafe-story { background: #ffe4cd; padding: 88px 0 96px; text-align: center; }
    .cafe-bean { width: 64px; height: 64px; display: block; margin: 0 auto 18px; }
    .cafe-story h2 { margin: 0 0 16px; font-size: 36px; color: #2b2b2b; }
    .cafe-page .cafe-story p { max-width: 860px; margin: 0 auto; color: #2b2b2b; line-height: 1.7; font-size: 20px; text-align: center; }
    .cafe-prices { padding: 64px 0; }
    .cafe-price-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center; }
    .cafe-prices h2 { margin: 0 0 18px; color: #2b2b2b; font-size: 28px; }
    .cafe-group { margin: 0 0 22px; }
    .cafe-group h3 { margin: 0 0 10px; font-size: 18px; color: #2b2b2b; font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .cafe-row { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; }
    .cafe-page .cafe-row span { color: #2b2b2b; }
    .cafe-price-grid img { width: 100%; height: 680px; object-fit: cover; display: block; }
    .cafe-aroma { min-height: 560px; background: #4a3428 center / cover no-repeat; display: flex; align-items: flex-end; padding: 48px 20px 64px; }
    .cafe-page p.cafe-aroma-text { max-width: 980px; margin: 0 auto; background: rgba(254, 255, 254, 0.55); color: #805e00; padding: 40px 48px; font-family: "Libre Baskerville", Georgia, serif; font-size: 24px; line-height: 1.45; font-weight: 400; }
    .cafe-news { background: rgba(128, 94, 0, 0.21); padding: 54px 0; }
    .cafe-news-row { display: flex; align-items: center; justify-content: space-between; gap: 28px; }
    .cafe-news h2 { margin: 0; max-width: 240px; color: #2b2b2b; font-size: 36px; line-height: 1.25; font-weight: 400; }
    .cafe-form { display: flex; gap: 0; flex: 1; justify-content: flex-end; }
    .cafe-form input { border: 1px solid #cfc3a4; padding: 16px 14px; width: min(371px, 100%); background: #fff; color: #2b2b2b; font-size: 16px; }
    .cafe-page button.cafe-sign { background: #805e00; color: #fff; border: 0; padding: 0 28px; min-height: 56px; cursor: pointer; font-size: 16px; }
    .cafe-page p.cafe-fine { margin: 0; padding: 28px 16px; text-align: center; color: #fff; background: #333; }
    @media (max-width: 1024px) {
        .cafe-bar { min-height: 64px; }
        .cafe-nav { display: none; }
        .cafe-toggle { display: inline-flex; }
        #cafe-menu:checked ~ .cafe-nav { display: flex; position: absolute; top: 64px; right: 0; z-index: 4; flex-direction: column; gap: 8px; padding: 12px 18px 16px; background: #fff; }
        .cafe-hero { min-height: calc(100vh - 64px); }
        .cafe-price-grid, .cafe-news-row { grid-template-columns: 1fr; display: grid; }
        .cafe-form { display: grid; grid-template-columns: 1fr auto; width: 100%; min-width: 0; }
        .cafe-form input { width: 100%; min-width: 0; }
        .cafe-price-grid img { height: 320px; }
        .cafe-news h2 { max-width: none; }
    }
</style>
@endsection

@section('content')
<div class="cafe-page">
    <header class="cafe-header">
        <div class="cafe-wrap cafe-bar">
            <a class="cafe-word" href="{{ site_url() }}">Company Logo</a>
            <input class="cafe-menu-input" id="cafe-menu" type="checkbox" aria-label="Menu">
            <ul class="cafe-nav">
                <li><a class="cafe-here" href="{{ site_url() }}">Home</a></li>
                <li><a href="{{ site_url() }}#gallery">Gallery</a></li>
                <li><a href="{{ site_url() }}#contacts">Contact Us</a></li>
            </ul>
            <label class="cafe-toggle" for="cafe-menu" aria-label="Menu"><span></span><span></span><span></span></label>
        </div>
    </header>

    <section class="cafe-hero" style="background-image: url('{{ template_asset('img/content/sdgjecqhka-1600jpg.jpg') }}');"></section>

    <section class="cafe-story" id="gallery">
        <div class="cafe-wrap">
            <svg class="cafe-bean" viewBox="0 0 64 64" aria-hidden="true">
                <path d="M34 6c12 7 18 18 16 30-2 12-12 22-24 22-8 0-14-4-16-10 6 2 14-1 18-8 5-8 6-18 4-28-1-4 0-6 2-6z" fill="none" stroke="#1c1c1c" stroke-width="2.2"/>
                <path d="M30 12c3 8 4 18 2 32" fill="none" stroke="#1c1c1c" stroke-width="2"/>
            </svg>
            <h2>Our Story</h2>
            <p>Greetings, loyal customers! We are excited to share with you some exciting new developments happening at our coffeeshop. First and foremost, we have expanded our menu to include a variety of new specialty coffee drinks. From creamy caramel macchiatos to spicy chai lattes, we now offer something for every coffee lover's taste buds. Our talented baristas have been hard at work perfecting these new recipes, and we can't wait for you to try them. In addition to our new menu offerings, we have also upgraded our coffee brewing equipment to ensure that every cup of coffee is brewed to perfection. Our new state-of-the-art espresso machine and grinders allow us to consistently produce the highest quality coffee for our customers. Of course, we have not been without our challenges. The ongoing pandemic has presented obstacles for small businesses like ours, but we have adapted to these challenges by implementing strict safety protocols to keep our staff and customers safe. From regular cleaning and sanitizing to providing contactless payment options, we are committed to creating a safe and welcoming environment for all who visit our coffeeshop. We want to thank each and every one of you for your continued support during these uncertain times. Your patronage allows us to continue doing what we love – serving up delicious coffee and creating a sense of community within our coffeeshop. We look forward to welcoming you back and sharing a cup of coffee with you soon. Thank you again for your support!</p>
        </div>
    </section>

    <section class="cafe-prices">
        <div class="cafe-wrap cafe-price-grid">
            <div>
                <h2>Our prices</h2>
                <div class="cafe-group">
                    <h3>Espresso</h3>
                    <div class="cafe-row"><span>Espresso</span><span>$ 3.25</span></div>
                    <div class="cafe-row"><span>Americano</span><span>$ 3.50</span></div>
                    <div class="cafe-row"><span>Macchiato</span><span>$ 3.75</span></div>
                    <div class="cafe-row"><span>Cortado</span><span>$ 4.25</span></div>
                </div>
                <div class="cafe-group">
                    <h3>Filter</h3>
                    <div class="cafe-row"><span>Drip</span><span>$ 3.00</span></div>
                    <div class="cafe-row"><span>Drip au Lait</span><span>$ 3.25</span></div>
                    <div class="cafe-row"><span>Pour Over</span><span>$ 4.50</span></div>
                </div>
                <div class="cafe-group">
                    <h3>Cold coffee</h3>
                    <div class="cafe-row"><span>Cold Brew</span><span>$ 4.00</span></div>
                    <div class="cafe-row"><span>Iced Latte</span><span>$ 5.25</span></div>
                </div>
            </div>
            <img src="{{ template_asset('img/layouts/coffee.jpg') }}" alt="A cup of coffee held in one hand">
        </div>
    </section>

    <section class="cafe-aroma" style="background-image: url('{{ template_asset('img/content/q3d20m1osc-1600jpg.jpg') }}');">
        <p class="cafe-aroma-text">There is no better start to the day than a morning cup of hot, fragrant coffee with a little milk, cinnamon and brown sugar. A sip of it charges all the senses and gives you an even better sense of aroma.</p>
    </section>

    <section class="cafe-news" id="contacts">
        <div class="cafe-wrap cafe-news-row">
            <h2>Sign up to newsletter</h2>
            <form class="cafe-form" action="{{ site_url() }}" method="get">
                <label for="cafe-name" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Name</label>
                <input id="cafe-name" type="text" name="name" placeholder="Name">
                <button class="cafe-sign" type="submit">Sign up</button>
            </form>
        </div>
    </section>
    <p class="cafe-fine">© All Rights Reserved.</p>
</div>
@endsection
