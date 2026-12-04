
const labels = ["JavaScript","Java","Python","Haskell","PHP","C","C#"];
const proportion = [40, 60, 75, 30, 30, 50, 30];
const chartColours = [
    "#F0DB4F",
    "#ED8B00",
    "#646464",
    "#453a62",
    "#474A8A",
    "#286ed7",
    "#682876"
];

new Chart("chartValues", {
    type: "doughnut",
    data: {
        labels: labels,
        datasets: [{
            backgroundColor: chartColours,
            data: proportion
        }]
    },
    options: {
        legend: {display: false}
    }
});
