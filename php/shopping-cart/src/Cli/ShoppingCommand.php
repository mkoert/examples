<?php

declare(strict_types=1);

namespace App\Cli;

use App\Customer\Domain\Model\Customer;
use App\Customer\Domain\Model\Name;
use App\Shared\Domain\Model\Address;
use App\Shipping\Infrastructure\Service\FlatRateShippingService;
use App\Store\Domain\Model\Cart;
use App\Store\Domain\Model\Item;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Question\Question;

class ShoppingCommand extends Command
{
    //TODO: move to db
    private const array CATALOG = [
        'Widget'       => 19.99,
        'Gadget'       => 49.99,
        'Thingamajig'  => 9.99,
        'Doohickey'    => 14.99,
        'Gizmo'        => 29.99,
    ];

    protected function configure(): void
    {
        $this
            ->setName('shopping')
            ->setDescription('Purchase Widgets')
            ->setHelp('Looking for widgets? You\'ve come to the right place!');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /* QuestionHelper */
        $helper = $this->getHelper('question');

        $output->writeln('<info>=== Welcome to the Widget Store! ===</info>');
        $output->writeln('');

        $firstName = $helper->ask($input, $output, new Question('Enter your first name: '));
        $lastName = $helper->ask($input, $output, new Question('Enter your last name: '));

        $customer = Customer::register(uniqid('user_'), Name::register($firstName, $lastName));
        $shippingService = FlatRateShippingService::register(5.00);
        $cart = Cart::register(uniqid('cart_'), $customer, $shippingService);

        // Warehouse (ships from) address
        $cart->addShippingFromAddress(
            Address::register('789 Delivery Ln', '', 'Miami', 'FL', '33101')
        );

        $output->writeln('');
        $output->writeln(sprintf('Hello, <comment>%s %s</comment>! Let\'s go shopping.', $firstName, $lastName));
        $output->writeln('');

        // 2-4. Pick items in a loop
        $catalogNames = array_keys(self::CATALOG);
        $catalogChoices = [];
        foreach (self::CATALOG as $name => $price) {
            $catalogChoices[] = sprintf('%s ($%.2f)', $name, $price);
        }

        do {
            $itemQuestion = new ChoiceQuestion(
                'Pick an item to add to your cart:',
                $catalogChoices,
            );
            $itemQuestion->setErrorMessage('Selection "%s" is invalid.');
            $chosen = $helper->ask($input, $output, $itemQuestion);

            // Extract item name from the choice string
            $itemIndex = array_search($chosen, $catalogChoices, true);
            $itemName = $catalogNames[$itemIndex];
            $itemPrice = self::CATALOG[$itemName];

            // 3. Pick quantity
            $qtyQuestion = new Question(sprintf('How many <comment>%s</comment> would you like? [1]: ', $itemName), '1');
            $qtyQuestion->setValidator(function ($answer) {
                $qty = (int) $answer;
                if ($qty < 1) {
                    throw new \RuntimeException('Quantity must be at least 1.');
                }
                return $qty;
            });
            $quantity = $helper->ask($input, $output, $qtyQuestion);

            $cart->addItem(Item::register(uniqid('item_'), $itemName, $quantity, $itemPrice));
            $output->writeln(sprintf('  Added <info>%d x %s</info> to your cart.', $quantity, $itemName));
            $output->writeln('');

            // 4. Add another item?
            $continueQuestion = new ConfirmationQuestion('Would you like to add another item? [Y/n]: ', true);
            $addMore = $helper->ask($input, $output, $continueQuestion);
        } while ($addMore);

        $output->writeln('');

        // 5. Enter your address
        $output->writeln('<info>=== Shipping Address ===</info>');
        $line1 = $helper->ask($input, $output, new Question('Street address: '));
        $line2 = $helper->ask($input, $output, new Question('Apt/Suite (press enter to skip): ', ''));
        $city = $helper->ask($input, $output, new Question('City: '));
        $state = $helper->ask($input, $output, new Question('State (e.g. FL): '));
        $zip = $helper->ask($input, $output, new Question('ZIP code: '));

        $address = Address::register($line1, $line2, $city, $state, $zip);
        $customer->updateAddress($address, 'default');
        $cart->addShippingToAddress($address);

        $output->writeln('');

        // 6. Output cost summary (like static-output.php)
        $name = $cart->getCustomer()->getName();
        $output->writeln('<info>=== Customer ===</info>');
        $output->writeln(sprintf('Name: %s %s', $name->getFirstName(), $name->getLastName()));
        $output->writeln(sprintf('Id:   %s', $cart->getCustomer()->getId()));

        $output->writeln('');
        $shippingFrom = $cart->getShippingFromAddress();
        $output->writeln('<info>=== Ships From ===</info>');
        $output->writeln(sprintf('%s, %s', $shippingFrom->getCity(), $shippingFrom->getState()));

        $output->writeln('');
        $shippingTo = $cart->getShippingToAddress();
        $output->writeln('<info>=== Ships To ===</info>');
        $output->writeln(sprintf('%s, %s, %s %s', $shippingTo->getLineOne(), $shippingTo->getCity(), $shippingTo->getState(), $shippingTo->getZip()));

        $output->writeln('');
        $output->writeln('<info>=== Items in Cart ===</info>');
        foreach ($cart->getItems() as $item) {
            $output->writeln(sprintf(
                '%s (x%d) @ $%.2f each',
                $item->getName(),
                $item->getQuantity(),
                $item->getPrice(),
            ));
            $output->writeln(sprintf(
                '  Item total (incl. tax + shipping): $%.2f',
                $cart->getItemCost($item),
            ));
        }

        $output->writeln('');
        $output->writeln(sprintf('<info>=== Order Summary (Cart: %s) ===</info>', $cart->getId()));
        $output->writeln(sprintf('Subtotal:  $%.2f', $cart->getSubtotal()));
        $output->writeln(sprintf('Tax (7%%):  $%.2f', $cart->getTotalTax()));
        $output->writeln(sprintf('Shipping:  $%.2f', $cart->getTotalShipping()));
        $output->writeln(sprintf('<comment>Total:     $%.2f</comment>', $cart->getTotal()));

        return Command::SUCCESS;
    }
}
