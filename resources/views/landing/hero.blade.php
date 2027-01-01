{{-- Hero: the first screen. Edit the text freely; when the Bangla text here differs from the text the small inline font was made for
     (public/css/hero-font.css), the page simply uses the normal full font instead. --}}
<section data-section="hero" class="hero">
  <div class="wrap narrow hero-col">
    <div class="hero-top">
      <p class="ht-h"><span class="hl">৩০ দিনের</span> মানি ব্যাক গ্যারান্টি!</p>
      <p class="ht-sub">মাত্র ১৫ থেকে ৩০ দিনে <b class="hl">৯৮.২% ব্যবহারকারী</b> রেজাল্ট পেয়েছেন</p>
    </div>
    <div class="video-box">
      <button type="button" class="yt yt-hero" data-yt="{{ $heroVid }}" data-title="Hero ভিডিও" aria-label="ভিডিও চালু করুন">
        <img src="{{ $heroSrc }}" @if($heroSet) srcset="{{ $heroSet }}" sizes="{{ $heroSizes }}" @endif alt="" width="1280" height="720" fetchpriority="high">
        <span class="play" aria-hidden="true"></span>
      </button>
    </div>
    <a href="#certs" class="seal-row" aria-label="BCSIR & BSTI Certified — সার্টিফিকেট দেখুন">
      <span class="medal"><span><img src="{{ $bcsir }}" srcset="{{ small_srcset($bcsir, 240) }}" sizes="48px" alt="BCSIR logo" width="40" height="40"></span></span>
      <span class="medal"><span><img src="{{ $bsti }}" alt="BSTI logo" width="40" height="28"></span></span>
      <span class="seal-txt"><b>BCSIR &amp; BSTI</b><span class="ribbon">{!! $shield !!} CERTIFIED</span></span>
    </a>
    <p class="refund">উপকারে না আসলে <span class="hl">সম্পূর্ণ টাকা ফেরত!</span></p>
    <div class="hero-copy">
      <!-- <p class="narr">মলম, তেল, শ্যাম্পু, ঘরোয়া রেমেডি অনেক কিছু ট্রাই করেছেন? এবার বেছে নিন আসল সমাধান।</p> -->
      <p class="narr hero-big">সোরিয়াসিস, খুশকি ও ফাংগাল ইনফেকশন
দূর করতে স্ক্যাল্প কেয়ার কম্বো।</p>
      <!-- <h1>সোরিয়াসিস, খুশকি ও ফাংগাল ইনফেকশন <span>দূর করতে <span class="hl">স্ক্যাল্প কেয়ার কম্বো।</span></span></h1> -->
    </div>
    <a href="#order" class="btn-cta" data-order-cta="hero">এখনই অর্ডার করুন {!! $arrow !!}</a>
  </div>
</section>
