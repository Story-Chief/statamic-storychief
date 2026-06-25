# StoryChief Plugin for Statamic

## Description

Connect your Statamic website to [StoryChief](https://storychief.io) and publish straight to Statamic.

## Installation

1. Add the addon through the addon manager or `composer require storychief/statamic-storychief`
2. Publish the configuration `php artisan vendor:publish --tag=storychief-config`

## Compatibility

| Addon version | Statamic version | Support status |
| --- | --- | --- |
| [Legacy addon](https://github.com/Story-Chief/statamic-addon) | `2.x` | Unsupported |
| `1.x` | `3.x`, `4.x`, `5.x` | Unsupported |
| `2.x` | `5.x`, `6.x` | Supported |

Composer will select the newest addon release compatible with the installed
Statamic version. New development and fixes target the `2.x` branch. The `1.x`
branch is retained for reference, but Statamic 3 and 4 are no longer supported.


## HOW IT WORKS

#### 1. Create a Statamic channel

If you don't already have an account on StoryChief, [sign up](https://app.storychief.io/register)! here. Once created,
add a Statamic channel on your workspace and take note of the encryption key it gives you.

#### 2. Install addon

- Install the addon through the Statamic addon manager of your website or by using composer:
  ```composer require storychief/statamic-storychief```

- Publish the configuration file:
  ```php artisan vendor:publish --tag=storychief-config```

- Set you collection (and blueprint) handle in the foreseen config options, as wel as your field mapping.

#### 3. Confirm

Set your website's url on your Statamic channel and press save. Your website should now be connected.

## REQUIREMENTS

- Statamic 5 or 6
- A StoryChief account

Not a StoryChief user yet? [Sign up for free](https://app.storychief.io/register)!
