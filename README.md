# World Cup Predictor

A prediction pool for the 2026 FIFA World Cup. Players predict the scoreline of every match, answer a set of tournament-wide side questions, and compete on a running leaderboard.

## Screenshots

![The leaderboard, ranking every player by total points alongside the champion they picked](docs/screenshots/leaderboard.png)

![Every player's prediction and points for a single fixture, revealed once it has kicked off](docs/screenshots/predictions.png)

![A player's profile page, listing their prediction and points earned for every knockout fixture](docs/screenshots/profile-predictions.png)

![The side questions on a player's profile, each answer marked right or wrong with the points it earned](docs/screenshots/profile-questions.png)

## Features

### Match predictions

- Score prediction for every fixture, locked automatically at kickoff
- Results view showing what everyone predicted
- Per-user profile pages with their full prediction history

### Side questions

- **Tournament**: the champion, the top scorer and how many goals they end on, the most goals in a single match, and the highest-scoring group stage team. Locks at the first group match.
- **Netherlands**: the top Dutch scorer, the first Dutch goalscorer, how far the Netherlands get, and how many different Dutch players score. Locks at the Netherlands' first match.
- **Knockouts**: the four semi-finalists, the two finalists, and how many penalty shootouts the tournament produces. Locks when the knockouts begin.

### Leaderboard

- Combined ranking across match predictions and question answers
- Nudges for fixtures and questions closing within the next two days
- Optional AI participants (ChatGPT, Claude) predicting alongside the human players, hidden behind a per-user toggle

### Admin

- Enter match scores, which scores every prediction for that fixture immediately
- Assign teams to knockout fixtures as the bracket resolves
- Grade questions
- Approve or reject registrations
- Read player-submitted feedback

### Accounts

- Username and password only
- Registration is open but every new account starts as pending and needs admin approval before it appears on the leaderboard

## Scoring

### Predictions

| Result | Points* |
| --- | --- |
| Exact scoreline | 10 |
| Correct result, and it was a draw | 7 |
| Correct result, and one of the two scores is exact | 7 |
| Correct result | 5 |
| Wrong result, but one of the two scores is exact | 2 |
| Nothing correct | 0 |

_*  Points are doubled for all knockout stage matches_

### Questions

Most questions are worth 10 points, rising to 25 for the top scorer and 50 for the champion. Multi-pick questions score each selection on its own, so the four semi-finalists at 10 each and the two finalists at 20 each are both worth up to 40. Every pick is all or nothing, and numeric answers have to land exactly.

## Tech stack

- **PHP 8.4**, **Laravel 13**
- **Livewire 4** with **Flux UI**
- **Tailwind**
- **Laravel Fortify** for authentication
- **PostgreSQL**
- **Docker** for production
