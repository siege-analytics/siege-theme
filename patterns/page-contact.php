<?php
/**
 * Title: Page — Contact
 * Slug: siege-theme/page-contact
 * Description: Contact page body built from native, editable blocks.
 * Categories: siege-content
 * Inserter: true
 *
 * @package siege-theme
 */
?>
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">

	<!-- wp:group {"style":{"spacing":{"padding":{"top":"88px","bottom":"20px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
	<div class="wp-block-group" style="padding-top:88px;padding-right:48px;padding-bottom:20px;padding-left:48px">

		<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"22px"}}}} -->
		<p class="eyebrow" style="margin-bottom:22px">Contact -- Start with where</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(2.6rem, 6vw, 5.25rem)","lineHeight":"1","letterSpacing":"-2px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink"} -->
		<h1 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(2.6rem, 6vw, 5.25rem);line-height:1;letter-spacing:-2px;margin-bottom:0">Tell us where you're stuck.</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1.3125rem","lineHeight":"1.55"},"spacing":{"margin":{"top":"26px"}}},"textColor":"ink-muted"} -->
		<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1.3125rem;line-height:1.55;margin-top:26px" class="has-ink-muted-color has-text-color">Every engagement starts with a scoping conversation -- no deck, no pitch. You describe the decision you're trying to make; we tell you honestly whether a spatial, statistical, or engineering approach fits, and what it would take.</p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"padding":{"top":"44px","bottom":"88px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
	<div class="wp-block-group" style="padding-top:44px;padding-right:48px;padding-bottom:88px;padding-left:48px">

		<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"56px"}}}} -->
		<div class="wp-block-columns">

			<!-- wp:column {"width":"58%"} -->
			<div class="wp-block-column" style="flex-basis:58%">

				<!-- wp:group {"className":"siege-form-card","layout":{"type":"default"}} -->
				<div class="wp-block-group siege-form-card">

					<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"12px","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"24px"}}},"textColor":"mono"} -->
					<p style="font-family:var(--wp--preset--font-family--mono);font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:24px" class="has-mono-color has-text-color">Request scoping</p>
					<!-- /wp:paragraph -->

					<!-- wp:html -->
					<form action="mailto:contact@siegeanalytics.com" method="POST" enctype="text/plain" style="display:grid;gap:22px;">
						<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;">
							<label style="display:block;">
								<span class="siege-form-label">Name</span>
								<input type="text" name="name" placeholder="Your name" required>
							</label>
							<label style="display:block;">
								<span class="siege-form-label">Organization</span>
								<input type="text" name="organization" placeholder="Campaign, company, nonprofit...">
							</label>
						</div>
						<label style="display:block;">
							<span class="siege-form-label">Email</span>
							<input type="email" name="email" placeholder="you@domain.com" required>
						</label>
						<label style="display:block;">
							<span class="siege-form-label">What are you working on?</span>
							<select name="topic">
								<option>Fractional CTO / technical leadership</option>
								<option>Spatial intelligence &amp; mapping</option>
								<option>Polling &amp; research</option>
								<option>Political financial analysis</option>
								<option>Data engineering</option>
								<option>Software engineering</option>
								<option>GIS training / implementation</option>
								<option>Not sure yet -- help me scope it</option>
							</select>
						</label>
						<label style="display:block;">
							<span class="siege-form-label">The decision you're trying to make</span>
							<textarea name="message" rows="5" placeholder="Where should we open? Who do we talk to first? Is this map telling us what we think it is?" style="resize:vertical;"></textarea>
						</label>
						<div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;">
							<button type="submit" style="font-family:var(--wp--preset--font-family--archivo);font-weight:700;font-size:0.9375rem;letter-spacing:0.5px;background:var(--wp--preset--color--green-deep);color:var(--wp--preset--color--paper);border:none;padding:16px 34px;cursor:pointer;">Send it &rarr;</button>
							<span style="font-family:var(--wp--preset--font-family--mono);font-size:12px;color:var(--wp--preset--color--mono);">We reply within two business days.</span>
						</div>
					</form>
					<!-- /wp:html -->

				</div>
				<!-- /wp:group -->

			</div>
			<!-- /wp:column -->

			<!-- wp:column {"width":"42%"} -->
			<div class="wp-block-column" style="flex-basis:42%">

				<!-- wp:group {"backgroundColor":"green-deep","textColor":"paper","style":{"spacing":{"padding":{"top":"22px","bottom":"22px","left":"24px","right":"24px"},"margin":{"bottom":"20px"}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group has-paper-color has-green-deep-background-color has-text-color has-background" style="margin-bottom:20px;padding-top:22px;padding-right:24px;padding-bottom:22px;padding-left:24px">

					<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"11px","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"green-phosphor"} -->
					<p style="font-family:var(--wp--preset--font-family--mono);font-size:11px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:0" class="has-green-phosphor-color has-text-color">Skip the wait</p>
					<!-- /wp:paragraph -->

					<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"6px"}}}} -->
					<div class="wp-block-buttons" style="margin-top:6px">

						<!-- wp:button {"backgroundColor":"paper","textColor":"green-deep","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.25rem"}}} -->
						<div class="wp-block-button"><a class="wp-block-button__link has-green-deep-color has-paper-background-color has-text-color has-background wp-element-button" href="https://calendly.com/siege_dheeraj/60min" target="_blank" rel="noopener" style="font-family:var(--wp--preset--font-family--archivo);font-size:1.25rem;font-weight:800">Book a 60-minute call →</a></div>
						<!-- /wp:button -->

					</div>
					<!-- /wp:buttons -->

				</div>
				<!-- /wp:group -->

				<!-- wp:group {"style":{"border":{"width":"1px","style":"solid"},"color":{"background":"var(--wp--preset--color--card)"},"spacing":{"padding":{"top":"22px","bottom":"22px","left":"24px","right":"24px"}}},"borderColor":"line-2","layout":{"type":"default"}} -->
				<div class="wp-block-group has-border-color has-line-2-border-color has-background" style="border-style:solid;border-width:1px;background-color:var(--wp--preset--color--card);padding-top:22px;padding-right:24px;padding-bottom:22px;padding-left:24px">

					<!-- wp:list {"className":"siege-contact-list","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"700","fontSize":"1.125rem"},"spacing":{"padding":{"left":"0"},"margin":{"top":"0","bottom":"0"}}},"textColor":"ink"} -->
					<ul style="font-family:var(--wp--preset--font-family--archivo);font-size:1.125rem;font-weight:700;margin-top:0;margin-bottom:0;padding-left:0" class="wp-block-list siege-contact-list has-ink-color has-text-color">

						<!-- wp:list-item -->
						<li><span class="siege-contact-label">Email</span><br><a href="mailto:contact@siegeanalytics.com">contact@siegeanalytics.com</a></li>
						<!-- /wp:list-item -->

						<!-- wp:list-item -->
						<li><span class="siege-contact-label">Phone</span><br><a href="tel:+15128505473">(512) 850-5473</a></li>
						<!-- /wp:list-item -->

						<!-- wp:list-item -->
						<li><span class="siege-contact-label">Based in</span><br>Austin, Texas</li>
						<!-- /wp:list-item -->

					</ul>
					<!-- /wp:list -->

					<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"0.9375rem"},"spacing":{"margin":{"top":"10px","bottom":"0"}}},"textColor":"mono"} -->
					<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:0.9375rem;margin-top:10px;margin-bottom:0" class="has-mono-color has-text-color">Working remotely across five continents. 100% minority-owned.</p>
					<!-- /wp:paragraph -->

				</div>
				<!-- /wp:group -->

				<!-- wp:group {"style":{"spacing":{"margin":{"top":"28px"}}},"layout":{"type":"default"}} -->
				<div class="wp-block-group" style="margin-top:28px">

					<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"12px","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"16px"}}},"textColor":"mono"} -->
					<p style="font-family:var(--wp--preset--font-family--mono);font-size:12px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px" class="has-mono-color has-text-color">What happens next</p>
					<!-- /wp:paragraph -->

					<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"14px"}}} -->
					<div class="wp-block-group">

						<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"14px"}}} -->
						<div class="wp-block-group">
							<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"13px","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"rust"} -->
							<p style="font-family:var(--wp--preset--font-family--mono);font-size:13px;font-weight:600;margin-top:0;margin-bottom:0" class="has-rust-color has-text-color">01</p>
							<!-- /wp:paragraph -->

							<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"ink-soft"} -->
							<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-top:0;margin-bottom:0" class="has-ink-soft-color has-text-color">We reply within two business days -- a real person, not a form letter.</p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->

						<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"14px"}}} -->
						<div class="wp-block-group">
							<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"13px","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"green-deep"} -->
							<p style="font-family:var(--wp--preset--font-family--mono);font-size:13px;font-weight:600;margin-top:0;margin-bottom:0" class="has-green-deep-color has-text-color">02</p>
							<!-- /wp:paragraph -->

							<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"ink-soft"} -->
							<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-top:0;margin-bottom:0" class="has-ink-soft-color has-text-color">A 30-minute scoping call to understand the decision and the data.</p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->

						<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"14px"}}} -->
						<div class="wp-block-group">
							<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"13px","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"link"} -->
							<p style="font-family:var(--wp--preset--font-family--mono);font-size:13px;font-weight:600;margin-top:0;margin-bottom:0" class="has-link-color has-text-color">03</p>
							<!-- /wp:paragraph -->

							<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"ink-soft"} -->
							<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-top:0;margin-bottom:0" class="has-ink-soft-color has-text-color">A short written proposal: approach, timeline, and a straight answer on fit.</p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->

					</div>
					<!-- /wp:group -->

				</div>
				<!-- /wp:group -->

			</div>
			<!-- /wp:column -->

		</div>
		<!-- /wp:columns -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
