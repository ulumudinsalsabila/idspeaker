<!-- Contact Section Begin -->
<section class="contact-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="section-title">
					<h2>{{ __('main.Location') }}</h2>
					<p>{{ __('main.Get_Direction_To_Center') }}</p>
				</div>
				<div class="cs-text">
					<div class="ct-address">
						<span>{{ __('main.Address') }}:</span>
						<p>{!! option('Address', 'Jalan Pangkalan Jati 1 RT. 027 RW. 008 No. 45 Kelurahan Gandul, Kecamatan Cinere, Kota Depok, Jawa Barat 16512, Indonesia') !!}</p>
					</div>
					<ul>
						<li>
							<span>{{ __('main.phone') }}:</span>
							{{ option('PhoneNumber', '') }}
						</li>
						<li>
							<span>{{ __('main.Email') }}:</span>
							{{ option('Email', '') }}
						</li>
					</ul>
					<ul>
						<li>
							<span>{{ __('main.Website') }}:</span>
							<p>@if(option('Website'))<a href="{{ option('Website') }}" target="_blank" rel="noopener">{{ option('Website') }}</a>@endif</p>
						</li>
						@if(option('Instagram'))
						<li>
							<span>{{ __('main.Instagram') }}:</span>
							<p>@if(option('Instagram'))<a href="{{ option('Instagram') }}" target="_blank" rel="noopener">{{ option('Instagram') }}</a>@endif</p> 
							-
						</li>
						@endif
					</ul>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="cs-map">
					@if(option('Googlemap'))
					<iframe
						src="{{ option('Googlemap') }}"
						width="600"
						height="400"
						class="cs-map-iframe"
						allowfullscreen=""
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade">
					</iframe>
					@endif
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Contact Section End -->