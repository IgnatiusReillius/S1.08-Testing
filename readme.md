## Sprint 1 Topic 8 - Testing

This topic is focused on PHPUnit tests.

## Exercises

- Level 1
    - Perform unit tests on the NumberChecker class.
    - Perform TDD for a speedometer logic.
- Level 2
    - Program a DataProvider for the previous NumberChecker class.
    - Program a DataProvider for the previous speedometer.
- Level 3
    - Using TDD, develop a library program where you can add, delete, edit, consult books, and return books with more than 500 pages. Each book has a title, author, ISBN, genre, and number of pages.

## Prerequisites

Before cloning the project, ensure the following tools are installed:

- **[Git](https://git-scm.com/install/windows)**
- **[Composer](https://getcomposer.org/download/)**

## Installation

### 1. Clone the repository
```
git clone https://github.com/IgnatiusReillius/S1.08-Testing.git
```
```
cd S1.08-Testing
```

### 2. Install PHP dependencies
```
composer install
```

## Testing

Now you can try running the different tests in the terminal:

- Level 1

```
.\vendor\bin\phpunit  .\Level-1\E-1\test\numberCheckerTest.php
```
```
.\vendor\bin\phpunit  .\Level-1\E-2\test\speedCheckerTest.php
```
- Level 2

```
.\vendor\bin\phpunit  .\Level-2\E-1\test\numberCheckerDataProvider.php
```
```
.\vendor\bin\phpunit  .\Level-2\E-2\test\speedCheckerDataProvider.php
```
- Level 3

```
.\vendor\bin\phpunit  .\Level-3\E-1\test\libraryTest.php
```


## License

This project is for educational purposes and part of the IT Academy exercises.