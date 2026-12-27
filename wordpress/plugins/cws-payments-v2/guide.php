<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="main" class="site-main">
<div id="cws-payment-guide" lang="en"><div class="cws-inner">
<div class="intro"><h1>Payments</h1><p>Alipay and WeChat Pay are the two main ways to pay in mainland China. Set up one before you go and keep a backup handy.</p></div>
<div class="cws-links"><a href="#cws-apps">Payment apps</a><a href="#cws-pay">How to pay</a><a href="#cws-fees">Fees & limits</a><a href="#cws-converter">Converter</a></div>
<section id="cws-apps"><h2><small>01</small>Choose a payment app</h2><div class="grid">
<article><img class="app-icon" src="<?php echo esc_url(plugins_url('alipay.jpg', __FILE__)); ?>" width="60" height="60" alt=""><div><h3>Alipay</h3><p>New to mobile payments in China? Sign up with your overseas phone number and link an eligible bank card.</p></div></article>
<article><img class="app-icon" src="<?php echo esc_url(plugins_url('wechat.jpg', __FILE__)); ?>" width="60" height="60" alt=""><div><h3>WeChat Pay</h3><p>Already using WeChat? Add an eligible card to your WeChat wallet. You can pay without installing another app.</p></div></article>
</div><aside><b>Travel tip</b> Carry a physical bank card and a little cash in small RMB notes as a backup.</aside></section>
<section id="cws-pay"><h2><small>02</small>Three ways to pay</h2><div class="grid three">
<figure><div class="pic"><i></i></div><h3>Scan the shop’s code</h3><p>Open Scan in your app. Scan the merchant’s QR code, enter or check the amount, then confirm.</p></figure>
<figure><div class="pic"><i></i></div><h3>Show your payment code</h3><p>If the cashier has a scanner, open your payment code and hold your screen toward them.</p></figure>
<figure><div class="pic"><i></i></div><h3>Alipay Tap!</h3><p>Look for 碰一下 at checkout. Hold your unlocked phone near the reader and follow the prompts. Availability varies by device and account.</p></figure>
</div></section>
<section id="cws-fees"><h2><small>03</small>Fees &amp; transaction limits</h2><p>For purchases made with an overseas bank card linked to either app.</p><div class="panel"><table><tr><th>Purchase amount</th><th>Platform fee</th></tr><tr><td>¥200 or less</td><td>Usually free</td></tr><tr><td>Over ¥200</td><td>3% may apply to the full amount</td></tr></table><div class="limits"><div><strong>US$5,000</strong>Up to this amount per payment</div><div><strong>US$50,000</strong>Up to this amount per year</div></div></div><p>For example, a 3% fee on ¥300 adds ¥9. Check the fee and your account limits in the app before paying. Your bank may charge additional fees.</p></section>
<section id="cws-converter"><h2><small>04</small>Currency converter</h2>
<p>Enter an amount on either side to see the equivalent in the other currency.</p>
<div class="panel convert">
<div class="pair">
<label>Chinese yuan<span class="money"><input id="cws-yuan" type="number" min="0" step="any" inputmode="decimal" value="100"><b>CNY</b></span></label>
<span class="arrows" aria-hidden="true">⇄</span>
<div><label for="cws-other">Your currency</label><div class="money"><input id="cws-other" type="number" min="0" step="any" inputmode="decimal"><select id="cws-currency" aria-label="Choose currency"></select></div></div>
</div>
<div class="rate"><label>1 <span id="cws-unit">USD</span> = <input id="cws-rate" type="number" min="0" step="any" inputmode="decimal" aria-label="Yuan per unit of foreign currency"> CNY</label><button id="cws-reset" type="button">Reset rate</button></div>
<div id="cws-notice" role="status"></div></div></section>

<div class="guide-end"><a href="https://english.shanghai.gov.cn/en-Individuals-BankingandPayments-Payments/20260921/c2c94d06a0454c8fa05386b80d0ae865.html">Official payment guide ↗</a><span>Checked 25 Dec 2026</span><a href="#cws-payment-guide">Back to top ↑</a></div>
</div></div></main>
<?php get_footer(); ?>
