<?php

final class Fetch
{
  public static function get($url)
  {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if (curl_errno($ch))
      return curl_error($ch);

    curl_close($ch);

    return $response;
  }
}
