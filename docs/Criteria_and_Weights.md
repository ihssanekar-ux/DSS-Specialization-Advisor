# Evaluation Criteria and Weights

## 1. Purpose

This document presents the evaluation criteria, their types, and their weights for the Decision Support System for University Specialization Selection.

The system compares university specializations using the Weighted Sum Model (WSM). The resulting scores are used to rank the alternatives and provide a recommendation.

## 2. Alternatives

The project statement proposes the following university specializations as alternatives:

- **P1:** Artificial Intelligence
- **P2:** Cybersecurity
- **P3:** Data Science
- **P4:** Information Systems and Software Engineering

## 3. Evaluation Criteria

Each specialization is evaluated according to six criteria:

| No. | Criterion | Type | Weight |
|---|---|---|---|
| 1 | Programming | Maximize | 0.20 |
| 2 | Mathematics | Maximize | 0.15 |
| 3 | Alignment with the student's competencies | Maximize | 0.20 |
| 4 | Career opportunities | Maximize | 0.20 |
| 5 | Difficulty | Minimize | 0.10 |
| 6 | Personal interest | Maximize | 0.15 |
| | **Total** | | **1.00** |

The weights sum to **1.00 (100%)**.

## 4. Criterion Types

The criterion type indicates the preferred direction of the evaluation:

- **Maximize:** A higher evaluation value is preferred.
- **Minimize:** A lower evaluation value is preferred.

For the **Difficulty** criterion, a higher value represents greater difficulty. Therefore, this criterion is treated as a minimization criterion.

## 5. Evaluation Scale

The performance of each specialization for each criterion is evaluated on a scale from **1 to 10**, as specified in the project statement.

For Difficulty, a higher score represents greater difficulty.

## 6. Weighted Sum Model (WSM)

The system uses the **Weighted Sum Model (WSM)** to evaluate and rank the available specializations.

The implemented process is:

1. Obtain the evaluation value of each specialization for each criterion.
2. Normalize the evaluation values according to the criterion type (Maximize or Minimize).
3. Multiply each normalized value by the corresponding criterion weight.
4. Add the weighted values to obtain the overall score for each specialization.
5. Display the specializations in descending order of their overall scores.
6. Recommend the specialization with the highest overall score.
7. Identify a tie if two or more specializations obtain the same score.

### 6.1 Min–Max Normalization

The project statement requires normalization according to criterion type but does not specify an exact normalization formula. For the implementation of this system, **Min–Max normalization** is used.

For each criterion, the minimum and maximum evaluation values among the alternatives being compared are identified:

- `x_ij`: Evaluation value of alternative i for criterion j.
- `min_j`: Minimum evaluation value for criterion j.
- `max_j`: Maximum evaluation value for criterion j.
- `r_ij`: Normalized value of alternative i for criterion j.

**For a Maximization criterion:**

\[
r_{ij} = \frac{x_{ij} - min_j}{max_j - min_j}
\]

**For a Minimization criterion:**

\[
r_{ij} = \frac{max_j - x_{ij}}{max_j - min_j}
\]

These formulas convert the criterion values to a normalized scale from 0 to 1, where a higher normalized value represents a more favorable result.

If all alternatives have the same evaluation value for a criterion (`max_j = min_j`), the implementation assigns a normalized value of **1** to every alternative for that criterion. This special case avoids division by zero and treats the criterion as providing no difference between the alternatives.

### 6.2 Weighted Score Calculation

After normalization, the overall score of each alternative is calculated using:

\[
Score_i = \sum_{j=1}^{n} (w_j \times r_{ij})
\]

Where:

- `Score_i`: Overall score of alternative i.
- `w_j`: Weight of criterion j.
- `r_ij`: Normalized value of alternative i for criterion j.
- `n`: Total number of criteria (six in this project).

Since the criterion weights sum to 1.00 and the normalized values are between 0 and 1, the overall score is also between 0 and 1.

### 6.3 Ranking and Recommendation

After calculating the overall score for each specialization, the system sorts the alternatives in descending order. The specialization with the highest score is presented as the recommended alternative.

If two or more specializations obtain the same overall score, the system identifies them as tied according to the implemented comparison.

## 7. Source and Implementation Notes

- The alternatives, evaluation criteria, criterion types, weights, evaluation scale, and general WSM process are based on the official DSS final project statement.
- The project statement does not specify the exact normalization formula.
- **Min–Max normalization is the formula used in the implemented application.** It is documented here to describe the actual system implementation and should not be interpreted as a formula explicitly prescribed by the project statement.
- The special-case rule for a criterion whose minimum and maximum values are equal (assigning a normalized value of 1) describes the behavior implemented in the application.
