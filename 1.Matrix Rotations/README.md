# Matrix Rotations

You are given a square matrix A of size N. The cells of the matrix are either 0 or 1. Consider the three
matrices that are obtained by rotating A by 90∘, by 180∘, and by 270∘, respectively.

We want to build another square matrix B of size N. Any cell from B should be equal to 1 if at least one
corresponding cell (same line and column) from A or one of its three rotations is also equal to 1.

Otherwise, it should be 0. Compute and output matrix B.

## Standard input

The first line contains a single integer value N.

Each of the following N lines contains N values from the set 0,1, representing matrix A.

## Standard output

The output should consist of N lines of N values, representing matrix B.

## Example
### Input
```
4
0 0 0 0
0 0 0 0
0 0 1 0
1 0 0 0
```
### output
```
1 0 0 1
0 1 1 0
0 1 1 0
1 0 0 1
```
