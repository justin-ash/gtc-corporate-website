<!-- Footer area start here -->
<footer class="main-footer footer-style-one">
  <div class="outer-box">
    <div class="row g-0 w-100">
      <div class="widgets-section">
        <div class="row">
          <div class="col-md-3 footer-column">
            <div class="footer-widget links-widget footer-box">
              <a href="{{ route('home') }}"><img src="{{ media_url(setting('logo', 'uploads/settings/logo.png')) }}" alt="{{ setting('app_name', 'Green Top') }}" style="max-height: 48px;"></a>

              <div class="widget-content">
                <p class="footer-text">{{ widget('FOOTER_ABOUT', 'description', 'Delivering innovative and sustainable solutions since 1951') }}</p>
                {{-- Social icons hidden from footer per request
                <ul class="footer-nav">
                  @if(setting('facebook'))<li><a href="{{ setting('facebook') }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>@endif
                  @if(setting('instagram'))<li><a href="{{ setting('instagram') }}" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>@endif
                  @if(setting('twitter'))<li><a href="{{ setting('twitter') }}" target="_blank" aria-label="X"><i class="fa-brands fa-x-twitter"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="13" height="13" fill="currentColor" style="display:inline-block; vertical-align:-0.125em;"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></i></a></li>@endif
                  @if(setting('linkedin'))<li><a href="{{ setting('linkedin') }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>@endif
                </ul>
                --}}
              </div>
            </div>
          </div>

          <div class="col-md-2 footer-column">
            <div class="footer-widget links-widget">
              <h4 class="widget-title">Quick links</h4>
              <div class="widget-content">
                <ul class="user-links">
                  <li><a href="{{ route('home') }}">Home</a></li>
                  <li><a href="{{ route('about') }}">About Us</a></li>
                  <li><a href="{{ route('services') }}">Our Expertise</a></li>
                  <li><a href="{{ route('gallery') }}">Gallery</a></li>
                  <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
              </div>
            </div>
          </div>

          <div class="col-md-2 footer-column">
            <div class="footer-widget links-widget">
              <h4 class="widget-title">Certifications</h4>
              <div class="widget-content">
                <ul class="user-links">
                  <li><a href="#0">ISO 9001:2015</a></li>
                  <li><a href="#0">ISO 14001:2015</a></li>
                  <li><a href="#0">ISO 45001:2018</a></li>
                  <li><a href="#0">Saudi Aramco Approved</a></li>
                </ul>
              </div>
            </div>
          </div>

          <div class="col-md-2 footer-column">
            <div class="footer-widget links-widget">
              <h4 class="widget-title">Services</h4>
              <div class="widget-content">
                <div class="info-item">
                  <ul class="user-links">
                    @php
                      $footerProjects = \App\Models\Project::where('is_active', 1)->take(5)->get();
                    @endphp
                    @foreach($footerProjects as $fp)
                      <li><a href="{{ route('project.detail', $fp->slug) }}">{{ $fp->project_name }}</a></li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3 footer-column">
            <div class="footer-widget links-widget">
              <h4 class="widget-title">Contact Info</h4>
              <div class="widget-content">
                <div class="info-item">
                  <ul>
                    <li><i class="fa-sharp fa-solid fa-location-dot"></i><span style="color: #ffffff;"> {!! format_address() !!}</span></li>
                    <li><i class="fa-sharp fa-solid fa-phone"></i><span> <a href="tel:{{ setting('phone', '+966 57 0075 993') }}" style="color: #ffffff !important; text-decoration: none;">{{ setting('phone', '+966 57 0075 993') }}</a></span></li>
                    <li><i class="fa-sharp fa-solid fa-envelope"></i><span> <a href="mailto:{{ setting('email', 'info@greentopindia.com') }}" style="color: #ffffff !important; text-decoration: none;">{{ setting('email', 'info@greentopindia.com') }}</a></span></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="footer-bottom">
        <p class="copyright-text">© {{ date('Y') }} {{ setting('app_name', 'Green Top Information & Technology') }}. All Rights Reserved</p>
        <p class="copyright-text"><a href="{{ route('about') }}">Privacy Policy</a> | <a href="{{ route('about') }}">Terms &amp; Conditions</a></p>
      </div>

    </div>
  </div>
</footer>
<!-- Footer area end here -->
