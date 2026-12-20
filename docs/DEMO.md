# Five-minute demonstration

1. Create a student account using a fictional name, a unique example.com email and ten-digit demo mobile beginning with 6–9. Select Admission. Complete the five steps with a valid DOB, six-digit PIN, exam details and CSE. Review and submit. Open the ADM reference and print or save as PDF.
2. In an incognito window sign in as the registrar created at setup. Open Admissions, select the reference, reject with a reason, then let the student correct and submit a fresh request. Approve the new one. The server assigns a registration number and freezes the current course fee.
3. Refresh the student's Home. Open Fees, simulate ₹50,000 then ₹30,000 against the original ₹1,20,000 CSE price. The first receipt retains ₹70,000, the second ₹40,000. Compare both in Status. No payment gateway is involved.
4. Request leave from the 10th to the 12th of a month. The duration is three days. Review it in the registrar's Leave queue. Refresh Status → Leave, open the LV reference and check remarks. Read the inbox.
5. Edit the student city and reload. Open the original admission summary to show how the snapshot preserved its previous address. Toggle dark appearance, then use the mobile menu. End by signing out.

## Viva notes

- The PHP front controller serves HTML on GET. jQuery intercepts forms and sends POST requests with the session CSRF token. The controller returns a JSON destination or error. The browser navigates to the updated record.
- PDO binds values. Record ownership is checked on the server. The browser never decides the student's ID or payable balance.
- An applicant has a student row before enrollment. Rejected applications remain available. Approval creates a fee account in the same transaction as the registration number.
- Each payment intent has a unique token. Matching retries return the same receipt. The balances view sums successful simulated payments. A student-row lock serializes writes. The immutable balance on each receipt records the amount outstanding at that time.
- Database dates are stored in UTC and rendered in India time. Leave dates use calendar days. Six course prices are fictional and configurable.
- Search, filtering and pagination run in the browser for classroom-size datasets. A larger installation would need server-side pagination.

## Quick practice tour

Start DEMO.bat and choose Demo Student. Try Ctrl+K, search for Leave and select two dates on the calendar. Submit a reason. Use the avatar to switch to Registrar and open pending leave. Review the LV reference and approve. Switch back to see the new notification. The inbox counter checks for updates every 20 seconds. Reopen a page to refresh its records.

On Fees, choose Pay fees and select half or full balance. Confirm a simulated transaction and use Print / Save PDF. On Status, search a reference or filter by result, then export matching records to CSV. On Admission, use Maya to try the five steps. Reload in the same tab to restore a draft. Sign out to clear the current draft.

Practice data stays in app/practice.sqlite. To start over, stop the demo and rename that file to a backup name. The next demo launch creates fresh sample data. This does not touch MySQL.
