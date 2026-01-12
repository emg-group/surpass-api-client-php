# SURPASS API client PHP

PHP implementation of the SURPASS's public API for Tool and Legislation entities.

## Getting started

### Installation

This package is recommended to be installed using composer.

```bash
# CLI
$ composer require emg-systems/surpass-api-client-php
```
```json lines
// Using composer.json
"require": {
  "emg-systems/surpass-api-client-php": "^1.0.0"
}
```
### Running the test

This package contains PHPUnit tests covering all the implemented endpoints of the API.

```bash
$ ./vendor/bin/phpunit test --configuration .phpunit.xml --coverage-text
```

### Example

```php
// Create an instance of the API client
$client = new Client();

// Retrieve the first 10 items of an unfiltered list of tools in alphabetical order.
$client->getTools();

// Retrieve the 2nd 8 items of a list of tools sorted by name
// where the required level of expertise is 'Intermediate',
// the method is 'Tool',
// the state of assessment is 'Middle stage of innovation',
// and the subscription type is 'Free/open source'.
$client->getTools('Intermediate', 'Tool', 'Middle stage of innovation', 'Free/open source', 8, 8, [['field' => 'name', 'dir' => 'asc']]);

// Retrieve the tool identified by 19.
$client->getTool(19);

// Retrieve the list of legislations.
$client->getLegislations();

// Retrieve legislations where the type is 'directive', the scope is 'EU', and the status to date ID is '2'.
$client->getLegislations('directive', 'EU', 2);

// Retrieve the legislation identified by 5.
$client->getLegislation(5);
```

## Versioning

We use [SemVer](http://semver.org/) for versioning. For the versions available, see the [tags on this repository](https://github.com/emg-group/surpass-api-client-php/tags).

## Authors

* **Bese Pál**, *EMG Group*

## License

This project is distributed under GPL-3.0 - see the [LICENCE](LICENCE) file for details.
