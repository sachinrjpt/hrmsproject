$(document).ready(function () {
    // Fetch countries from API
    fetch('https://restcountries.com/v3.1/all')
        .then(response => response.json())
        .then(data => {
            let countryDropdown = $("#countryDropdown");

            // Sort countries alphabetically
            let sortedCountries = data.sort((a, b) => a.name.common.localeCompare(b.name.common));

            // Append countries to dropdown
            sortedCountries.forEach(country => {
                let isSelected = country.name.common === "India" ? "selected" : "";
                countryDropdown.append(new Option(country.name.common, country.name.common, isSelected, isSelected));
            });

            // Manually trigger change event for Select2 (if using it)
            countryDropdown.val("India").trigger("change");
        })
        .catch(error => console.error("Error fetching countries:", error));
});
