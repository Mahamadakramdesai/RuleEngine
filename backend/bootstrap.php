<?php

require_once 'config/Database.php';
require_once 'core/Container.php';

require_once 'interfaces/RuleAssignmentRepositoryInterface.php';
require_once 'repositories/MysqlRuleAssignmentRepository.php';
require_once 'services/RuleAssignmentService.php';
require_once 'validators/RuleValidator.php';

$container = new Container();

// DB
$container->bind(PDO::class, function() {
    return new PDO("mysql:host=localhost;dbname=rule_engine", "root", "");
});

// Repository
$container->bind(RuleAssignmentRepositoryInterface::class, function($c) {
    return new MysqlRuleAssignmentRepository(
        $c->resolve(PDO::class)
    );
});

// Validator
$container->bind(RuleValidator::class, function() {
    return new RuleValidator();
});

// Service
$container->bind(RuleAssignmentService::class, function($c) {
    return new RuleAssignmentService(
        $c->resolve(RuleAssignmentRepositoryInterface::class),
        $c->resolve(RuleValidator::class)
    );
});

return $container;