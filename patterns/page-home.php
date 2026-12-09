<?php
/**
 * Title: Page — Home
 * Slug: siege-theme/page-home
 * Description: Home page body built from native, editable blocks.
 * Categories: siege-content
 * Inserter: true
 *
 * @package siege-theme
 */
?>
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">

<!-- ======================== HERO ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"120px","bottom":"100px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="padding-top:120px;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"60px"}}}} -->
<div class="wp-block-columns">

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"22px"}}}} -->
<p class="eyebrow" style="margin-bottom:22px">Spatial intelligence for campaigns &amp; causes</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(2.6rem, 6vw, 5.25rem)","lineHeight":"1","letterSpacing":"-2px"},"spacing":{"margin":{"bottom":"30px"}}},"textColor":"ink"} -->
<h1 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(2.6rem, 6vw, 5.25rem);line-height:1;letter-spacing:-2px;margin-bottom:30px">Everything happens somewhere.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1.375rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"36px"}}},"textColor":"ink-muted"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1.375rem;line-height:1.5;margin-bottom:36px" class="has-ink-muted-color has-text-color">We build the precinct maps, voter files, and spatial databases that power field programs and legal strategy. When the data has a where, we make it work.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-buttons">

<!-- wp:button {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"700","fontSize":"0.9375rem","letterSpacing":"0.5px"},"color":{"background":"#97C148","text":"#16150f"},"border":{"radius":"0px"},"spacing":{"padding":{"top":"16px","bottom":"16px","left":"34px","right":"34px"}}}} -->
<div class="wp-block-button" style="font-family:var(--wp--preset--font-family--archivo);font-weight:700;font-size:0.9375rem"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="border-radius:0px;color:#16150f;background-color:#97C148;padding-top:16px;padding-right:34px;padding-bottom:16px;padding-left:34px">Request scoping call &rarr;</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"700","fontSize":"0.9375rem","letterSpacing":"0.5px"},"border":{"radius":"0px"},"spacing":{"padding":{"top":"16px","bottom":"16px","left":"34px","right":"34px"}}}} -->
<div class="wp-block-button is-style-outline" style="font-family:var(--wp--preset--font-family--archivo);font-weight:700;font-size:0.9375rem"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/services/' ) ); ?>" style="border-radius:0px;padding-top:16px;padding-right:34px;padding-bottom:16px;padding-left:34px">Explore services &rarr;</a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">

<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line-2)"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/case-studies/tx-precincts.png' ) ); ?>" alt="Texas precinct-level boundary estimation map" style="border-color:var(--wp--preset--color--line-2);border-style:solid;border-width:1px;aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- ======================== THESIS (dark) ======================== -->

<!-- wp:group {"className":"siege-dark-section","style":{"spacing":{"padding":{"top":"100px","bottom":"100px","left":"48px","right":"48px"}}},"backgroundColor":"ink","layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group siege-dark-section has-ink-background-color has-background" style="padding-top:100px;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"20px"}}},"textColor":"mono-dim"} -->
<p class="eyebrow has-mono-dim-color has-text-color" style="margin-bottom:20px">Our thesis</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"clamp(1.875rem, 4vw, 3.25rem)","lineHeight":"1.05","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"40px"}}},"textColor":"green-pale"} -->
<h2 class="wp-block-heading has-green-pale-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:clamp(1.875rem, 4vw, 3.25rem);line-height:1.05;letter-spacing:-1.5px;margin-bottom:40px">The choropleth is the easy part.</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px"}}}} -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1.125rem","lineHeight":"1.6"}},"textColor":"paper"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1.125rem;line-height:1.6" class="has-paper-color has-text-color">The hard part is the spatial database underneath. Matching voter files to precincts, reconciling Census geographies across vintages, building crosswalks when the boundaries shift mid-cycle.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1.125rem","lineHeight":"1.6"}},"textColor":"paper"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1.125rem;line-height:1.6" class="has-paper-color has-text-color">We do the infrastructure work that makes the map possible. Our clients get answers that hold up because the data underneath was built to withstand scrutiny.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- ======================== SERVICES GRID ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"100px","bottom":"100px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="padding-top:100px;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"22px"}}}} -->
<p class="eyebrow" style="margin-bottom:22px">What we do</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(1.875rem, 4vw, 3.25rem)","lineHeight":"1.05","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"48px"}}},"textColor":"ink"} -->
<h2 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(1.875rem, 4vw, 3.25rem);line-height:1.05;letter-spacing:-1.5px;margin-bottom:48px">Services</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"siege-card-grid","layout":{"type":"default"}} -->
<div class="wp-block-group siege-card-grid">

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"14px"}}}} -->
<p class="eyebrow" style="margin-bottom:14px">Signature</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Precinct Mapping</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Build, reconcile, and maintain precinct boundary shapefiles from county-level source data.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"14px"}}}} -->
<p class="eyebrow" style="margin-bottom:14px">Signature</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Spatial Databases</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">PostGIS-backed warehouses that join voter files, Census demographics, and election results by geography.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"14px"}}}} -->
<p class="eyebrow" style="margin-bottom:14px">Signature</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Geocoding &amp; Matching</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Turn address lists into map-ready point data with precinct and district assignment.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"14px"}}}} -->
<p class="eyebrow" style="margin-bottom:14px">Signature</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Redistricting Analysis</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Expert analysis of proposed boundary changes and their impact on representation.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Election Data Management</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Ingest, normalize, and warehouse election results across jurisdictions and vintages.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Custom Map Production</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Publication-quality thematic maps for reports, litigation exhibits, and campaign materials.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Expert Witness &amp; Testimony</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Technical testimony on spatial methodology, data provenance, and boundary analysis.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"34px","bottom":"34px","left":"32px","right":"32px"}}},"backgroundColor":"ink","layout":{"type":"default"}} -->
<div class="wp-block-group has-ink-background-color has-background" style="margin-top:0;padding-top:34px;padding-right:32px;padding-bottom:34px;padding-left:32px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"green-pale"} -->
<h3 class="wp-block-heading has-green-pale-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px">Something else?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"18px"}},"color":{"text":"#e6e2d6"}}} -->
<p class="has-text-color" style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:18px;color:#e6e2d6">If your problem has a where, we can probably help.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"700","fontSize":"12px","letterSpacing":"0.5px"},"spacing":{"margin":{"bottom":"0"}}}} -->
<p style="font-family:var(--wp--preset--font-family--archivo);font-weight:700;font-size:12px;letter-spacing:0.5px;margin-bottom:0"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="color:var(--wp--preset--color--green-pale);text-decoration:none">Get in touch &rarr;</a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- ======================== CASE STUDIES ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"100px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"22px"}}}} -->
<p class="eyebrow" style="margin-bottom:22px">Selected work</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(1.875rem, 4vw, 3.25rem)","lineHeight":"1.05","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"48px"}}},"textColor":"ink"} -->
<h2 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(1.875rem, 4vw, 3.25rem);line-height:1.05;letter-spacing:-1.5px;margin-bottom:48px">Case Studies</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1px"}}}} -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line-2)"}},"backgroundColor":"card","layout":{"type":"default"}} -->
<div class="wp-block-group has-card-background-color has-background" style="border-color:var(--wp--preset--color--line-2);border-style:solid;border-width:1px">

<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/work/georgia-runoffs/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/case-studies/florida.png' ) ); ?>" alt="Georgia Senate Runoffs precinct map" style="aspect-ratio:16/10;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"28px","bottom":"28px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:28px;padding-right:32px;padding-bottom:28px;padding-left:32px">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.6875rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.6875rem;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:12px" class="has-mono-color has-text-color">Campaigns &middot; 2021</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px"><a href="<?php echo esc_url( home_url( '/work/georgia-runoffs/' ) ); ?>">Georgia Senate Runoffs</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Full precinct-level spatial database supporting field operations across 159 counties.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line-2)"}},"backgroundColor":"card","layout":{"type":"default"}} -->
<div class="wp-block-group has-card-background-color has-background" style="border-color:var(--wp--preset--color--line-2);border-style:solid;border-width:1px">

<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url( '/work/boundary-estimation/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/case-studies/tx-polygons.png' ) ); ?>" alt="Texas boundary estimation polygon map" style="aspect-ratio:16/10;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"28px","bottom":"28px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:28px;padding-right:32px;padding-bottom:28px;padding-left:32px">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.6875rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.6875rem;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:12px" class="has-mono-color has-text-color">Method &middot; 2023</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px"><a href="<?php echo esc_url( home_url( '/work/boundary-estimation/' ) ); ?>">Boundary Estimation</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Novel methodology for estimating precinct boundaries when official shapefiles are unavailable.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line-2)"}},"backgroundColor":"card","layout":{"type":"default"}} -->
<div class="wp-block-group has-card-background-color has-background" style="border-color:var(--wp--preset--color--line-2);border-style:solid;border-width:1px">

<!-- wp:group {"style":{"dimensions":{"aspectRatio":"16/10"},"spacing":{"padding":{"top":"24px","bottom":"24px","left":"24px","right":"24px"}}},"backgroundColor":"ink","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group has-ink-background-color has-background" style="aspect-ratio:16/10;padding-top:24px;padding-right:24px;padding-bottom:24px;padding-left:24px">

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"2.5rem","lineHeight":"1.1","letterSpacing":"-1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"paper"} -->
<p class="has-text-align-center has-paper-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-size:2.5rem;font-weight:900;letter-spacing:-1px;line-height:1.1;margin-bottom:0"><a href="<?php echo esc_url( home_url( '/work/polling-as-ethnography/' ) ); ?>">Polling is<br>listening.</a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"28px","bottom":"28px","left":"32px","right":"32px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:28px;padding-right:32px;padding-bottom:28px;padding-left:32px">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.6875rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.6875rem;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:12px" class="has-mono-color has-text-color">Method &middot; Perspective</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.375rem","lineHeight":"1.15","letterSpacing":"-0.5px"},"spacing":{"margin":{"bottom":"12px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.375rem;line-height:1.15;letter-spacing:-0.5px;margin-bottom:12px"><a href="<?php echo esc_url( home_url( '/work/polling-as-ethnography/' ) ); ?>">Polling as Ethnography</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Listening at scale, disciplined into method. Survey and focus-group work treated as fieldwork.</p>
<!-- /wp:paragraph -->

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

<!-- ======================== PROOF STRIP ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"60px","bottom":"60px","left":"48px","right":"48px"}},"border":{"top":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line)"},"bottom":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line)"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="border-top:1px solid var(--wp--preset--color--line);border-bottom:1px solid var(--wp--preset--color--line);padding-top:60px;padding-right:48px;padding-bottom:60px;padding-left:48px">

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px"}}}} -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(2rem,4vw,3.5rem)","lineHeight":"1","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink"} -->
<p class="has-text-align-center has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(2rem,4vw,3.5rem);line-height:1;letter-spacing:-1.5px;margin-bottom:0">93-100%</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.75rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"0"}}},"textColor":"mono"} -->
<p class="has-text-align-center has-mono-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-size:0.75rem;letter-spacing:1.5px;text-transform:uppercase;margin-top:8px;margin-bottom:0">Geocode match rate</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(2rem,4vw,3.5rem)","lineHeight":"1","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink"} -->
<p class="has-text-align-center has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(2rem,4vw,3.5rem);line-height:1;letter-spacing:-1.5px;margin-bottom:0">65K</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.75rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"0"}}},"textColor":"mono"} -->
<p class="has-text-align-center has-mono-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-size:0.75rem;letter-spacing:1.5px;text-transform:uppercase;margin-top:8px;margin-bottom:0">Precincts mapped</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(2rem,4vw,3.5rem)","lineHeight":"1","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink"} -->
<p class="has-text-align-center has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(2rem,4vw,3.5rem);line-height:1;letter-spacing:-1.5px;margin-bottom:0">56 hrs</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.75rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"0"}}},"textColor":"mono"} -->
<p class="has-text-align-center has-mono-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-size:0.75rem;letter-spacing:1.5px;text-transform:uppercase;margin-top:8px;margin-bottom:0">Avg. turnaround</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(2rem,4vw,3.5rem)","lineHeight":"1","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink"} -->
<p class="has-text-align-center has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(2rem,4vw,3.5rem);line-height:1;letter-spacing:-1.5px;margin-bottom:0">2011</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.75rem","letterSpacing":"1.5px","textTransform":"uppercase"},"spacing":{"margin":{"top":"8px","bottom":"0"}}},"textColor":"mono"} -->
<p class="has-text-align-center has-mono-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-size:0.75rem;letter-spacing:1.5px;text-transform:uppercase;margin-top:8px;margin-bottom:0">Year founded</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- ======================== AUDIENCES ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"100px","bottom":"100px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="padding-top:100px;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:paragraph {"className":"eyebrow","style":{"spacing":{"margin":{"bottom":"22px"}}}} -->
<p class="eyebrow" style="margin-bottom:22px">Who we work with</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"900","fontSize":"clamp(1.875rem, 4vw, 3.25rem)","lineHeight":"1.05","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"48px"}}},"textColor":"ink"} -->
<h2 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:900;font-size:clamp(1.875rem, 4vw, 3.25rem);line-height:1.05;letter-spacing:-1.5px;margin-bottom:48px">Built for people who need shapes.</h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"36px"}}}} -->
<div class="wp-block-columns">

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"className":"siege-audience-col","layout":{"type":"default"}} -->
<div class="wp-block-group siege-audience-col">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.125rem","lineHeight":"1.15"},"spacing":{"margin":{"bottom":"10px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.125rem;line-height:1.15;margin-bottom:10px">Campaigns</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Field programs that need precinct-level targeting, walk-list geography, and turf-cut maps.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"className":"siege-audience-col","style":{"border":{"top":{"color":"var(--wp--preset--color--rust)","width":"2px","style":"solid"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group siege-audience-col" style="border-top-color:var(--wp--preset--color--rust);border-top-style:solid;border-top-width:2px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.125rem","lineHeight":"1.15"},"spacing":{"margin":{"bottom":"10px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.125rem;line-height:1.15;margin-bottom:10px">Legal Teams</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Litigation support for redistricting challenges, VRA claims, and boundary disputes.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"className":"siege-audience-col","style":{"border":{"top":{"color":"var(--wp--preset--color--link-color)","width":"2px","style":"solid"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group siege-audience-col" style="border-top-color:var(--wp--preset--color--link-color);border-top-style:solid;border-top-width:2px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.125rem","lineHeight":"1.15"},"spacing":{"margin":{"bottom":"10px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.125rem;line-height:1.15;margin-bottom:10px">Advocacy Orgs</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Nonprofits and civic groups that need demographic overlays, canvass universes, and spatial reporting.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">

<!-- wp:group {"className":"siege-audience-col","style":{"border":{"top":{"color":"var(--wp--preset--color--ink)","width":"2px","style":"solid"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group siege-audience-col" style="border-top-color:var(--wp--preset--color--ink);border-top-style:solid;border-top-width:2px">

<!-- wp:heading {"level":3,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"1.125rem","lineHeight":"1.15"},"spacing":{"margin":{"bottom":"10px"}}},"textColor":"ink"} -->
<h3 class="wp-block-heading has-ink-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:1.125rem;line-height:1.15;margin-bottom:10px">Researchers</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"ink-faint"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1rem;line-height:1.5;margin-bottom:0" class="has-ink-faint-color has-text-color">Political scientists and demographers who need clean, joinable spatial data for analysis.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

<!-- ======================== TECH STRIP ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"48px","bottom":"48px","left":"48px","right":"48px"}},"border":{"top":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line)"},"bottom":{"width":"1px","style":"solid","color":"var(--wp--preset--color--line)"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="border-top:1px solid var(--wp--preset--color--line);border-bottom:1px solid var(--wp--preset--color--line);padding-top:48px;padding-right:48px;padding-bottom:48px;padding-left:48px">

<!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-bottom:0" class="has-mono-color has-text-color">Pandas</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"line-3"} -->
<p style="margin-bottom:0" class="has-line-3-color has-text-color">&rarr;</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-bottom:0" class="has-mono-color has-text-color">GeoPandas</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"line-3"} -->
<p style="margin-bottom:0" class="has-line-3-color has-text-color">&rarr;</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-bottom:0" class="has-mono-color has-text-color">PostGIS</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"line-3"} -->
<p style="margin-bottom:0" class="has-line-3-color has-text-color">&rarr;</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-bottom:0" class="has-mono-color has-text-color">MapServer</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"line-3"} -->
<p style="margin-bottom:0" class="has-line-3-color has-text-color">&rarr;</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-bottom:0" class="has-mono-color has-text-color">Apache Sedona</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0"}}},"textColor":"line-3"} -->
<p style="margin-bottom:0" class="has-line-3-color has-text-color">&rarr;</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"mono"} -->
<p style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-bottom:0" class="has-mono-color has-text-color">Spark</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- ======================== TESTIMONIAL ======================== -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"100px","bottom":"100px","left":"48px","right":"48px"}}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group" style="padding-top:100px;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:quote {"style":{"border":{"left":{"width":"0px"}},"spacing":{"padding":{"left":"0"}}}} -->
<blockquote class="wp-block-quote" style="border-left-width:0px;padding-left:0">

<!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1.5rem","lineHeight":"1.45","fontStyle":"italic"}},"textColor":"ink-muted"} -->
<p style="font-family:var(--wp--preset--font-family--newsreader);font-size:1.5rem;line-height:1.45;font-style:italic" class="has-ink-muted-color has-text-color">"Siege Analytics built our precinct maps from scratch when no one else could. Their spatial database became the backbone of our entire field operation."</p>
<!-- /wp:paragraph -->
<cite style="font-family:var(--wp--preset--font-family--archivo);font-size:0.875rem;font-weight:600;font-style:normal;color:var(--wp--preset--color--ink);">Jon Reznick, Field Director</cite></blockquote>
<!-- /wp:quote -->

</div>
<!-- /wp:group -->

<!-- ======================== CONTACT CTA (dark) ======================== -->

<!-- wp:group {"className":"siege-cta-band","style":{"spacing":{"padding":{"top":"100px","bottom":"100px","left":"48px","right":"48px"}}},"backgroundColor":"ink","layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group siege-cta-band has-ink-background-color has-background" style="padding-top:100px;padding-right:48px;padding-bottom:100px;padding-left:48px">

<!-- wp:paragraph {"className":"eyebrow","textAlign":"center","style":{"spacing":{"margin":{"bottom":"20px"}}},"textColor":"mono-dim"} -->
<p class="eyebrow has-text-align-center has-mono-dim-color has-text-color" style="margin-bottom:20px">Start a conversation</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"800","fontSize":"clamp(1.875rem, 4vw, 3.25rem)","lineHeight":"1.05","letterSpacing":"-1.5px"},"spacing":{"margin":{"bottom":"20px"}}},"textColor":"green-pale"} -->
<h2 class="wp-block-heading has-text-align-center has-green-pale-color has-text-color" style="font-family:var(--wp--preset--font-family--archivo);font-weight:800;font-size:clamp(1.875rem, 4vw, 3.25rem);line-height:1.05;letter-spacing:-1.5px;margin-bottom:20px">Have a question about where?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--newsreader)","fontSize":"1.125rem","lineHeight":"1.5"},"spacing":{"margin":{"bottom":"36px"}}},"textColor":"paper"} -->
<p class="has-text-align-center has-paper-color has-text-color" style="font-family:var(--wp--preset--font-family--newsreader);font-size:1.125rem;line-height:1.5;margin-bottom:36px">Tell us about your project. We will scope the work and get back to you within 48 hours.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">

<!-- wp:button {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--archivo)","fontWeight":"700","fontSize":"0.9375rem","letterSpacing":"0.5px"},"color":{"background":"#97C148","text":"#16150f"},"border":{"radius":"0px"},"spacing":{"padding":{"top":"16px","bottom":"16px","left":"34px","right":"34px"}}}} -->
<div class="wp-block-button" style="font-family:var(--wp--preset--font-family--archivo);font-weight:700;font-size:0.9375rem"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="border-radius:0px;color:#16150f;background-color:#97C148;padding-top:16px;padding-right:34px;padding-bottom:16px;padding-left:34px">Get in touch &rarr;</a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontSize":"0.8125rem","letterSpacing":"1px"},"spacing":{"margin":{"top":"20px"}}},"textColor":"mono-dim"} -->
<p class="has-text-align-center has-mono-dim-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-size:0.8125rem;letter-spacing:1px;margin-top:20px">contact@siegeanalytics.com</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
