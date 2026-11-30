# Week 16 L1 - sessions and authentication: findings

Own XAMPP only, localhost. Code written with an AI assistant, say so in
ai-usage-log.md. Fill in what you really see.

## Task 1 - login
- HttpOnly ticked on PHPSESSID (DevTools > Application > Cookies)?
- SameSite value:
- Session id on login page:      after login (dashboard):
- Wrong password response vs unknown email response (View Source, same?):
- 4th, 5th wrong attempt on one account, how long did it take?
- Back button after logout shows:

## Task 2 - IDOR
Two accounts: A = , B =
- A's item id: , B's item id:
- A opens view-vulnerable.php?id=<B's id>. What happened:
- A opens view-fixed.php?id=<B's id>. What happened:
- Both accounts can still open their own items in view-fixed.php? 
Why 404 leaks less than "not allowed":

## Task 3 - session attacks
(a) Fixation
- id before login:      id after login with regenerate line commented out:
- how an attacker who set that id first gets in:
- id before / after with the line restored:

(b) Hijacking
- copied PHPSESSID into a second browser, dashboard loaded? 
- with HttpOnly on, what does it stop (reading the cookie from JavaScript)?
- what does it NOT stop (the cookie is still sent by the browser, it can be
  stolen from the network or another way, replay still works):

## Discussion
Why does every site still use session cookies?
