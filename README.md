# tgkw-adc/hyperf-captcha

```shell
composer require tgkw-adc/hyperf-captcha
```

# 发布配置

```php
php bin/hyperf.php vendor:publish tgkw-adc/hyperf-captcha
```

# 使用案例

```php
# 创建图片验证码
$data = \TgkwAdc\HyperfCaptcha\captcha_create();
$key = $data['key']; # 验证码标识
$key = $data['img']; # 验证码图片
# 验证图片验证码
# $code: 用户输入的验证码
# $key: 创建验证码的时候返回的key
\TgkwAdc\HyperfCaptcha\captcha_verify($code,$key);
```


















