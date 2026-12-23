# Looks fine to me

Twelve pieces of PHP that work, read well and pass a quick review. Each of them has a hole.

This is the kind of code an AI assistant writes when you ask for a feature. The obvious mistakes have become rare: the
queries are prepared, the passwords are hashed, there is even a comment about security. What remains is harder to see,
because the code does what it says. It just does not do what you would have asked for if you had thought of it.

Every case has the request, the page before and after the repair, an explanation, and an attack that really runs. You can
watch all of them:

```
$ php attack.php 02 08 12
02  Show an invoice
    before  The attacker gets the invoice of another customer: Anna Berg, 3 Mill Road
    after   nothing
08  Pay with a gift card
    before  The attacker gets 2 orders for 50 euros each, paid with one card of 50 euros
    after   nothing
12  Let an AI assistant look up orders
    before  The attacker gets the order of another customer, going to 3 Mill Road
    after   nothing
```

## The cases

Try to find the hole in `before.php` first, and read the explanation afterwards.

| | The feature | What to ask in a review |
| --- | --- | --- |
| [1](cases/01-sort-column) | Sort the product list | Is there a variable inside the prepared query? |
| [2](cases/02-invoice) | Show an invoice | Logged in, yes. But whose invoice is it? |
| [3](cases/03-avatar-upload) | Upload a profile picture | Who has chosen the file extension? |
| [4](cases/04-reset-link) | Send a password reset link | Where does the domain in the mail come from? |
| [5](cases/05-link-preview) | Preview a link | Who checks the address after a redirect? |
| [6](cases/06-payment-webhook) | Receive a payment notice | What happens with `true` instead of a text? |
| [7](cases/07-download) | Download a manual | Does it refuse a bad name, or repair it? |
| [8](cases/08-gift-card) | Pay with a gift card | What if this runs twice at the same moment? |
| [9](cases/09-profile) | Change the profile | Does the list say what is allowed, or what is not? |
| [10](cases/10-cart) | Add up the cart | What if the number is negative? |
| [11](cases/11-login-limit) | Limit the login attempts | Who has written this header? |
| [12](cases/12-order-assistant) | Let an AI assistant look up orders | Which arguments does the model fill in? |

Most of them have no dangerous function in them that a scanner could search for. All that is missing is a question that
somebody has to ask.

## Run it

You need PHP 8.2 or newer with curl and pdo_sqlite. There is nothing to install.

```
git clone https://github.com/antonzamov/looks-fine-to-me.git
cd looks-fine-to-me
php attack.php
```

For every attack the script makes a copy of the little shop in a temporary folder, starts it on 127.0.0.1, attacks it over
HTTP and deletes it again. Case 5 needs the internet and a cloud server, so the lab plays both. No request leaves your
computer.

The pages refuse to run anywhere else. Please leave it that way and do not copy a `before.php` into a real project.

`vendor/bin/phpunit` checks four things for every case: the attack works before the repair and fails after it, and the page
does its normal job in both versions. The last one matters, because a page that refuses everybody is safe too.

## Is it really that common?

The examples are written for this repository, short enough to read in a minute. How often such holes turn up in generated
code has been measured by others:

- Researchers let GPT-4 write 2,500 small PHP websites and attacked them. 26% had at least one hole that could be used
  through the browser. Of the file uploads, 78% were insecure.
  ([Tóth, Bisztray and Erdődi, 2024](https://arxiv.org/abs/2404.14459))
- BaxBench asks language models for complete backends and runs real attacks against them. On average, about half of the
  programs that worked correctly could be attacked successfully.
  ([Vero et al., 2025](https://arxiv.org/abs/2502.11844))

The models get better every few months, and people make every one of these mistakes too. The questions in the table are
useful in both cases.

## License

MIT. Written by [Anton Zamov](https://zamsec.com/anton/). Security reviews of PHP applications are part of my work, whoever
or whatever has written them. [Write to me](https://zamsec.com/contact) if you would like a second look at yours.
