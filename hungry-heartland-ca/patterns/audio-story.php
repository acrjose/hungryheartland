<?php
/**
 * Title: Audio story with transcript
 * Slug: hungry-heartland-ca/audio-story
 * Categories: hhca-multimedia
 * Keywords: audio, podcast, radio, listen, mp3, transcript, soundcloud, spotify
 * Description: Audio player with title, credits, description and an expandable transcript. Upload an MP3 into the Audio block, or replace it with a SoundCloud/Spotify embed.
 *
 * @package HungryHeartlandCA
 */

?>
<!-- wp:group {"metadata":{"name":"Audio story"},"className":"hh-audio-story","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group hh-audio-story"><!-- wp:paragraph {"className":"is-style-hh-kicker"} -->
<p class="is-style-hh-kicker">Listen</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size">Audio story title</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-hh-credit"} -->
<p class="is-style-hh-credit">Reported by [name] · Produced by [name] · [length] minutes</p>
<!-- /wp:paragraph -->

<!-- wp:audio {"metadata":{"name":"Audio player (upload an MP3)"}} /-->

<!-- wp:paragraph -->
<p>A short description of the audio story: who you hear from and what it is about.</p>
<!-- /wp:paragraph -->

<!-- wp:details {"metadata":{"name":"Transcript"}} -->
<details class="wp-block-details"><summary>Read the transcript</summary><!-- wp:paragraph -->
<p>Paste the full transcript here. Transcripts make audio accessible to people who are deaf or hard of hearing and help search engines find the story.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->
