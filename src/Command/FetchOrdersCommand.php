<?php

declare(strict_types=1);

namespace App\Command;

use App\Integration\Baselinker\Application\Message\FetchOrdersMessage;
use App\Integration\Baselinker\Domain\Enum\MarketplaceType;
use DateTimeImmutable;
use Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Throwable;

#[AsCommand(
    name: 'app:baselinker:fetch-orders',
    description: 'Dispatches BL order fetch for a given marketplace and time range.',
)]
final class FetchOrdersCommand extends Command
{
    public function __construct(
        private readonly MessageBusInterface $bus,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('marketplace', InputArgument::REQUIRED, 'allegro|amazon')
            ->addArgument('from', InputArgument::REQUIRED, 'From date (YYYY-MM-DD)')
            ->addArgument('to', InputArgument::REQUIRED, 'To date (YYYY-MM-DD)')
            ->addArgument('page', InputArgument::OPTIONAL, 'Page number', '1');
    }

    /**
     * @throws ExceptionInterface
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $marketplace = MarketplaceType::from((string)$input->getArgument('marketplace'));

            $from = $this->parseDate((string)$input->getArgument('from'));
            $to = $this->parseDate((string)$input->getArgument('to'));
        } catch (Throwable $e) {
            $output->writeln('<error>'.$e->getMessage().'</error>');
            return Command::FAILURE;
        }

        $from = $from->setTime(0, 0, 0);
        $to = $to->setTime(23, 59, 59);

        $page = (int)$input->getArgument('page');
        if ($page < 1) {
            $page = 1;
        }

        $this->bus->dispatch(new FetchOrdersMessage($marketplace, $from, $to, $page));

        $output->writeln(sprintf(
            'Dispatched fetch-orders for %s (%s -> %s), page=%d',
            $marketplace->value,
            $from->format('Y-m-d'),
            $to->format('Y-m-d'),
            $page
        ));

        return Command::SUCCESS;
    }

    /**
     * @throws Exception
     */
    private function parseDate(string $input): DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $input);
        $errors = DateTimeImmutable::getLastErrors();

        if ($date === false || ($errors !== false && $errors['error_count'] > 0)) {
            throw new Exception(sprintf('Invalid date "%s". Expected format: YYYY-MM-DD.', $input));
        }

        return $date;
    }
}
