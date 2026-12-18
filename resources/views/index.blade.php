@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Libre+Baskerville:400,700|Source+Sans+3:400,600&display=swap">
<style>
    body.Coffeeshop .navigation-holder,
    body.Coffeeshop .footer-background { display: none !important; }
    .cafe-page { background: #fff; color: #2b2b2b; font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .cafe-page h1, .cafe-page h2, .cafe-page h3, .cafe-page p, .cafe-page a, .cafe-page li, .cafe-page button, .cafe-page input { font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .cafe-page h1, .cafe-page h2, .cafe-page h3 { font-family: "Libre Baskerville", Georgia, serif; color: #2b2b2b; }
    .cafe-page p { color: #2b2b2b; }
    .cafe-page a { color: #2b2b2b; text-decoration: none; }
    .cafe-wrap { width: min(1080px, calc(100% - 40px)); margin: 0 auto; }
    .cafe-header { background: #fff; }
    .cafe-bar { display: flex; align-items: center; justify-content: space-between; min-height: 72px; gap: 16px; }
    .cafe-page a.cafe-word { color: #986b46; font-family: "Libre Baskerville", Georgia, serif; font-size: 22px; }
    .cafe-nav { display: flex; gap: 22px; list-style: none; margin: 0; padding: 0; }
    .cafe-page .cafe-nav a { color: #2b2b2b; font-size: 16px; }
    .cafe-hero { min-height: 560px; background: #4a3428 center / cover no-repeat; }
    .cafe-story { background: #ffbb83; padding: 72px 0; }
    .cafe-story-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 28px; align-items: center; }
    .cafe-story h2 { margin: 0 0 16px; font-size: 36px; color: #2b2b2b; }
    .cafe-page .cafe-story p { margin: 0; color: #2b2b2b; line-height: 1.6; }
    .cafe-story img { width: 100%; height: 360px; object-fit: cover; display: block; }
    .cafe-prices { padding: 64px 0; }
    .cafe-prices h2 { text-align: center; margin: 0 0 28px; color: #2b2b2b; }
    .cafe-cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
    .cafe-cols h3 { margin: 0 0 12px; font-size: 18px; color: #986b46; }
    .cafe-row { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-bottom: 1px solid #eee; }
    .cafe-page .cafe-row span { color: #2b2b2b; }
    .cafe-quote { padding: 20px 0 64px; }
    .cafe-card { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #efe6dc; padding: 36px 32px; text-align: center; box-shadow: 0 10px 30px rgba(80,50,20,0.06); }
    .cafe-page .cafe-card p { margin: 0; font-family: "Libre Baskerville", Georgia, serif; font-size: 20px; line-height: 1.6; color: #2b2b2b; }
    .cafe-news { background: #f6efe4; padding: 48px 0; }
    .cafe-news-row { display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap; }
    .cafe-news h2 { margin: 0; color: #2b2b2b; font-size: 28px; }
    .cafe-form { display: flex; gap: 0; }
    .cafe-form input { border: 1px solid #e2d5c4; padding: 12px 14px; min-width: 220px; background: #fff; color: #2b2b2b; }
    .cafe-page button.cafe-sign { background: #986b46; color: #fff; border: 0; padding: 0 22px; cursor: pointer; }
    .cafe-page p.cafe-fine { margin: 0; padding: 16px; text-align: center; color: #8a8a8a; background: #fff; }
    @media (max-width: 800px) {
        .cafe-story-grid, .cafe-cols { grid-template-columns: 1fr; }
        .cafe-hero { min-height: 360px; }
    }
</style>
@endsection

@section('content')
<div class="cafe-page">
    <header class="cafe-header">
        <div class="cafe-wrap cafe-bar">
            <a class="cafe-word" href="{{ site_url() }}">Coffeeshop</a>
            <ul class="cafe-nav">
                <li><a href="{{ site_url() }}">Home</a></li>
                <li><a href="{{ site_url() }}#gallery">Gallery</a></li>
                <li><a href="{{ site_url() }}#contacts">Contact Us</a></li>
            </ul>
        </div>
    </header>

    <section class="cafe-hero" style="background-image: url('{{ template_asset('img/content/sdgjecqhka-1600jpg.jpg') }}');"></section>

    <section class="cafe-story" id="gallery">
        <div class="cafe-wrap cafe-story-grid">
            <div>
                <h2>Our Story</h2>
                <p>Greetings, loyal customers! We are excited to share with you some exciting new developments happening at our coffeeshop. First and foremost, we have expanded our menu to include a variety of new specialty coffee drinks. From creamy caramel macchiatos to spicy chai lattes, we now offer something for every coffee lover's taste buds. Our talented baristas have been hard at work perfecting these new recipes, and we can't wait for you to try them. In addition to our new menu offerings, we have also upgraded our coffee brewing equipment to ensure that every cup of coffee is brewed to perfection. Our new state-of-the-art espresso machine and grinders allow us to consistently produce the highest quality coffee for our customers. Of course, we have not been without our challenges. The ongoing pandemic has presented obstacles for small businesses like ours, but we have adapted to these challenges by implementing strict safety protocols to keep our staff and customers safe. From regular cleaning and sanitizing to providing contactless payment options, we are committed to creating a safe and welcoming environment for all who visit our coffeeshop. We want to thank each and every one of you for your continued support during these uncertain times. Your patronage allows us to continue doing what we love – serving up delicious coffee and creating a sense of community within our coffeeshop. We look forward to welcoming you back and sharing a cup of coffee with you soon. Thank you again for your support!</p>
            </div>
            <img src="{{ template_asset('img/content/q3d20m1osc-1600jpg.jpg') }}" alt="">
        </div>
    </section>

    <section class="cafe-prices">
        <div class="cafe-wrap">
            <h2>Our prices</h2>
            <div class="cafe-cols">
                <div>
                    <h3>Espresso</h3>
                    <div class="cafe-row"><span>Espresso</span><span>$ 3.25</span></div>
                    <div class="cafe-row"><span>Americano</span><span>$ 3.50</span></div>
                    <div class="cafe-row"><span>Macchiato</span><span>$ 3.75</span></div>
                    <div class="cafe-row"><span>Cortado</span><span>$ 4.25</span></div>
                </div>
                <div>
                    <h3>Filter</h3>
                    <div class="cafe-row"><span>Drip</span><span>$ 3.00</span></div>
                    <div class="cafe-row"><span>Drip au Lait</span><span>$ 3.25</span></div>
                    <div class="cafe-row"><span>Pour Over</span><span>$ 4.50</span></div>
                </div>
                <div>
                    <h3>Cold coffee</h3>
                    <div class="cafe-row"><span>Cold Brew</span><span>$ 4.00</span></div>
                    <div class="cafe-row"><span>Iced Latte</span><span>$ 5.25</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="cafe-quote">
        <div class="cafe-wrap">
            <div class="cafe-card">
                <p>There is no better start to the day than a morning cup of hot, fragrant coffee with a little milk, cinnamon and brown sugar. A sip of it charges all the senses and gives you an even better sense of aroma.</p>
            </div>
        </div>
    </section>

    <section class="cafe-news" id="contacts">
        <div class="cafe-wrap cafe-news-row">
            <h2>Sign up to newsletter</h2>
            <form class="cafe-form" action="{{ site_url() }}" method="get">
                <label for="cafe-email" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Email</label>
                <input id="cafe-email" type="email" name="email" placeholder="Email">
                <button class="cafe-sign" type="submit">Sign up</button>
            </form>
        </div>
    </section>
    <p class="cafe-fine">© {{ date('Y') }} All Rights Reserved.</p>
</div>
@endsection
