<?php

return [
  /*
  |===============================================
  | Machine Module
  |===============================================
  |
  | image_cache: cache Apple device images under public/ (default off).
  | mactracker_links: show mactracker:// model links (default off).
  |
  */

  'image_cache' => env('IMAGE_CACHE', false),
  'mactracker_links' => env('MACTRACKER_LINKS', false),
];
