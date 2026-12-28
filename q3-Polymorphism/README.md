

How checkout() gives different results

checkout() accepts any PaymentMethod and only calls getName() and getFee(). Each class has its own version of these methods, and PHP runs the one belonging to the object passed in. This is polymorphism: the same call behaves differently depending on the object, so no if, switch or instanceof is needed.

Adding a gift voucher

Add one class, for example GiftVoucher implements PaymentMethod, with its own getName() and getFee(). Then create an object of it where it is needed, such as in the array in index.php.

checkout(), the PaymentMethod interface and the other payment classes do not change.
