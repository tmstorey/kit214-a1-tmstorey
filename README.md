# kit214-assignment-1

**Welcome to AssignmentONE — your number one solution for KIT214 assignments.**

## Features

* Login
* Logout
* Registration
* Password hashing — with salt
* Password strength meter
* Data encryption
* QR codes
* Two factor authentication
* Single-use recovery codes
* Data decryption
* IP address geolocation
* Access logs
* MVC
* Tables
* Lists
* JSON
* HTML
* Prepared SQL statements
* Environment variables
* PHP
* Libraries
* HTTP requests
* HTTPS
* JavaScript
* Error messages
* Documentation
* CSS
* ASCII art
* Unicode arithmetic
* Images
* Parallax
* Emoji
* And much more...

## Configuration

* Apache site configuration:
  * `SSLCertificateFile      /etc/ssl/certs/apache-selfsigned.crt`
  * `SSLCertificateKeyFile /etc/ssl/private/apache-selfsigned.key`
  * `SetEnv DB_USER assignment1`
  * `SetEnv DB_PASSWORD` **\[REDACTED\]**
  * `SetEnv DATABASE assignment1`
  * `SetEnv SODIUM_KEY` **\[REDACTED\]**
  * `SetEnv RAPIDAPI_KEY` **\[REDACTED\]**
```
<Directory "/var/www/html">
  ErrorDocument 404 /404.php
</Directory>
```
* ports.conf:
  * `Listen 3389`
```
<IfModule ssl_module>
#       Listen 443
</IfModule>
```
* php.ini:
  * `session.use_strict_mode = 1`
  * `session.cookie_secure = 1`
  * `session.cookie_httponly = 1`
  * `session.cookie_samesite = "Strict"`
  * `session.sid_length = 32`

## References

* Images:
  * [assets/development.jpg](https://pixabay.com/photos/kid-notebook-computer-learns-1520705/)
  * [assets/group.jpg](https://pixabay.com/photos/students-computers-laptops-smiling-1807505/)
  * [assets/woman-laptop.jpg](https://pixabay.com/illustrations/woman-laptop-happy-computer-8703991/)
  * [assets/github.svg](https://github.com/edent/SuperTinyIcons)
  * assets/logo.svg created in [Inkscape](https://inkscape.org/)
  * All other images created in [GIMP](https://www.gimp.org/)
* Video:
  * [Sound track](https://pixabay.com/music/upbeat-soft-background-music-368633/)
* Libraries:
  * [robthree/twofactorauth](https://github.com/RobThree/TwoFactorAuth): Used for 2FA.
  * [bacon/bacon-qr-code](https://github.com/Bacon/BaconQrCode): Used for QR codes.
  * [guzzlehttp/guzzle](https://github.com/guzzle/guzzle): Used for API calls.
  * [bjeavons/zxcvbn-php](https://github.com/bjeavons/zxcvbn-php): Used for password strength checking (server-side).
  * [alcohol/iso3166](https://github.com/alcohol/iso3166): Used for displaying country names.
  * Installed using [Composer](https://getcomposer.org)
* Scripts:
  * [js/external/scroll-timeline.js](https://github.com/flackr/scroll-timeline): Used for parallax scrolling on index page.
  * [js/external/zxcvbn.js](https://github.com/dropbox/zxcvbn): Used for password strength checking (client-side).
* APIs:
  * [ip-to-location](https://rapidapi.com/sk-global-sk-global-default/api/ip-to-location1)
  * [asciified](https://asciified.thelicato.io)
* Reference material:
  * Course lectures and tutorials
  * Basically all of [MDN](https://developer.mozilla.org)
  * [PHP Manual](https://www.php.net/manual/en/index.php)
  * [MySQL documentation](https://dev.mysql.com/doc/refman/8.4/en/)
  * [Every Layout](https://every-layout.dev/)
  * [CSS Tricks](https://css-tricks.com/bringing-back-parallax-with-scroll-driven-css-animations/)
  * [Stack Overflow](https://stackoverflow.com/)
* No Generative AI was used in the making of this assignment.
