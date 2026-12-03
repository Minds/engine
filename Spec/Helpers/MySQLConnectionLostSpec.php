<?php

namespace Spec\Minds\Helpers;

use Minds\Helpers\MySQLConnectionLost;
use PDOException;
use PhpSpec\ObjectBehavior;

class MySQLConnectionLostSpec extends ObjectBehavior
{
    public function it_is_initializable()
    {
        $this->shouldHaveType(MySQLConnectionLost::class);
    }

    public function it_should_detect_gone_away_from_error_info()
    {
        $e = new PDOException('SQLSTATE[HY000]: General error: 2006 MySQL server has gone away');
        $e->errorInfo = ['HY000', 2006, 'MySQL server has gone away'];
        $this::is($e)->shouldBe(true);
    }

    public function it_should_detect_lost_connection_from_message()
    {
        $this::is(new PDOException('SQLSTATE[HY000]: General error: 2013 Lost connection to MySQL server during query'))->shouldBe(true);
    }

    public function it_should_detect_a_wrapped_gone_away()
    {
        $inner = new PDOException('SQLSTATE[HY000]: General error: 2006 MySQL server has gone away');
        $this::is(new \Exception('Failed to process message', 0, $inner))->shouldBe(true);
    }

    public function it_should_ignore_other_errors()
    {
        $e = new PDOException('SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry');
        $e->errorInfo = ['23000', 1062, 'Duplicate entry'];
        $this::is($e)->shouldBe(false);
        $this::is(new \Exception('Failed to process message'))->shouldBe(false);
        $this::is(null)->shouldBe(false);
    }
}
