# Logging extension for Job Queue for Yii2 based on Beanstalkd

[![Build status](https://github.com/JC-IT/yii2-job-queue-logging/actions/workflows/ci.yaml/badge.svg?branch=master)](https://github.com/JC-IT/yii2-job-queue-logging/actions/workflows/ci.yaml?query=branch%3Amaster)
[![Code coverage](https://img.shields.io/endpoint?url=https%3A%2F%2Fraw.githubusercontent.com%2FJC-IT%2Fyii2-job-queue-logging%2Fbadges%2Fcoverage.json)](https://github.com/JC-IT/yii2-job-queue-logging/actions/workflows/ci.yaml?query=branch%3Amaster)
[![Latest version](https://img.shields.io/packagist/v/jc-it/yii2-job-queue-logging)](https://packagist.org/packages/jc-it/yii2-job-queue-logging)
[![PHP version](https://img.shields.io/packagist/dependency-v/jc-it/yii2-job-queue-logging/php)](https://packagist.org/packages/jc-it/yii2-job-queue-logging)
[![License](https://img.shields.io/packagist/l/jc-it/yii2-job-queue-logging)](LICENSE)

This extension provides a package extends the job queue implementation with logging.

```bash
$ composer require jc-it/yii2-job-queue-logging
```

or add

```
"jc-it/yii2-job-queue-logging": "<latest version>"
```

to the `require` section of your `composer.json` file.

## Configuration

- Register `\JCIT\jobqueue\interfaces\JobHandlerLoggerInterface::class` in your DI, with `\JCIT\jobqueue\components\JobHandlerLogger::class` or your own implementation
- Add `\JCIT\jobqueue\migrations` to your migration namespaces, or extend the migrations of this package and of `jc-it/yii2-job-queue-recurring`, and run them
- Either use `\JCIT\jobqueue\traits\LoggingHandlerTrait::class` in your JobHandler or extend `\JCIT\jobqueue\jobHandlers\LoggingHandler::class`, and implement `handleInternal`
- `\JCIT\jobqueue\events\JobQueueEvent` is triggered on `->put` and `->handle` to enable even more precise logging

## Credits
- [Sam Mousa](https://github.com/SamMousa)
- [Joey Claessen](https://github.com/joester89)
