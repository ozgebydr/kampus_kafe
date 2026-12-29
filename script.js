const toggle = document.querySelector('#toggle');
const sidebar = document.querySelector('#sidebar');

document.body.classList.remove('closed');

if (toggle && sidebar) {

    toggle.setAttribute('aria-expanded', 'false');

    toggle.addEventListener('click', function () {

        sidebar.classList.toggle('open');

        toggle.setAttribute(
            'aria-expanded',
            String(sidebar.classList.contains('open'))
        );

    });
}

document.querySelectorAll('[data-amount]').forEach(b => {

    b.addEventListener('click', function () {

        const amount = document.querySelector('#amount');

        if (amount) {
            amount.value = b.dataset.amount;
        }

    });

});