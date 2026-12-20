<?php

// Help page content (spec 3.9): one section for each page 3.2–3.8.
return [
    'sections' => [
        'register' => [
            'title' => 'Sign up',
            'steps' => [
                'Open the Sign up page from the menu.',
                'Fill in Username (3–20 characters, letters and digits only), Email (name@domain.extension), Password (8–30 characters, at least one letter and one digit) and Confirm password.',
                'Press “Create account”. If a field is wrong, the error message appears in red under it.',
                'Once the account is created, the Log in page opens with the message “Account created. You can now log in.”. The new account already has the predefined categories.',
            ],
        ],
        'login' => [
            'title' => 'Log in and log out',
            'steps' => [
                'Enter your Username and Password, then press “Log in”.',
                'If the details are correct, the Dashboard opens. Otherwise the message “Incorrect username or password” appears.',
                'To leave your account, press “Log out” on the right of the menu.',
                'The session closes automatically after 30 minutes without activity.',
            ],
        ],
        'dashboard' => [
            'title' => 'Dashboard',
            'steps' => [
                'The current balance is all income minus all expenses. A negative balance is shown in red.',
                'Below the balance you see this month’s income and expenses.',
                'If a budget for the current month is exceeded, the warning appears on the Dashboard.',
                'The list shows your latest 5 transactions. The “Add transaction” button opens the form.',
            ],
        ],
        'transactions' => [
            'title' => 'Transactions',
            'steps' => [
                'Press “Add transaction”, choose the Type (Income or Expense), the Amount (0.01–999,999.99), the Date (not in the future), the Category and, optionally, a Description (at most 100 characters). Press “Save”.',
                'The list shows 20 transactions per page, newest first. Use “Previous” and “Next” for the other pages.',
                '“Edit” opens the form filled in with the transaction. “Delete” asks “Are you sure you want to delete this transaction?”: “Yes” deletes it, “No” keeps it.',
                'The filters above the list (period, category, type, text in the description) can be combined. Press “Apply filters”; “Clear filters” shows the full list again.',
            ],
        ],
        'categories' => [
            'title' => 'Categories',
            'steps' => [
                'Your account has predefined categories: Food, Rent, Utilities, Transport, Health, Entertainment, Other (expenses) and Salary, Scholarship, Other income (income).',
                'For a new category, type the Name (2–30 characters), choose the Type and press “Add”. Two categories cannot have the same name and type.',
                '“Rename” changes the category name, with the same rules.',
                '“Delete” removes a category without transactions, after confirmation. A category that has transactions cannot be deleted.',
            ],
        ],
        'budgets' => [
            'title' => 'Budgets',
            'steps' => [
                'Choose the month and year and press “Show” to see the budgets for that month.',
                'For a new budget choose the expense category, month, year and amount (1.00–999,999.99), then press “Save”. Saving again for the same category and month replaces the old budget.',
                'Each budget shows the amount spent, the amount remaining and a progress bar: green under 80%, yellow between 80% and 100% (“Close to the budget limit”), red over 100% (“Budget exceeded by X”).',
            ],
        ],
        'reports' => [
            'title' => 'Reports',
            'steps' => [
                'Choose the month and year (the current month by default) and press “Show”.',
                'The page shows total income, total expenses and the difference.',
                'The table and the pie chart show the month’s expenses by category, with the share of the total. The bar chart compares income and expenses over the last 6 months.',
                'If the selected month has no transactions, the message “There are no transactions in the selected month” appears.',
            ],
        ],
    ],
    'language_note' => 'Change the language with the RO / EN switch on the right of the menu. Your choice is kept for your next log in.',
];
