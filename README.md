# Logging extension for Job Queue for Yii2 based on Beanstalkd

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
