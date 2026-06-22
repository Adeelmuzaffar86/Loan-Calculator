<?php
/*
Plugin Name: Loan Calculator
Description: A loan calculator plugin with a widget.
Version: 1.0
Author: Adeel Muzaffar
*/

function loan_calculator($loan_label = 'Loan Amount', $interest_label = 'Interest Rate', $year_label = 'Loan Duration') {
    ?>
    <style>
        .slidecontainer {
            width: 100%;
        }

        .slider {
            -webkit-appearance: none;
            width: 100%;
            height: 10px;
            border-radius: 5px;
            background: #d3d3d3;
            outline: none;
            opacity: 0.7;
            -webkit-transition: .2s;
            transition: opacity .2s;
        }

        .slider:hover {
            opacity: 1;
        }

        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 23px;
            height: 24px;
            border: 0;
            background-color: #e4e4e4;
            cursor: pointer;
            border-radius: 50%;
        }

        .slider::-moz-range-thumb {
            width: 23px;
            height: 24px;
            border: 0;
            background-color: #e4e4e4;
            cursor: pointer;
        }

        .output {
            padding: 5px;
            border-radius: 5px;
            height: 45px;
            font-size: 20px;
            width: 100%;
            color: black;
        }

        input[type='range']::-webkit-slider-runnable-track {
            -webkit-appearance: none;
            color: #13bba4;
        }

        .range-slider {
            display: flex;
            justify-content: space-between;
        }

        .slider_div {
            width: 69%;
        }

        .output_div {
            width: 29%;
            display: flex;
        }

        .sign {
            background: lightgrey;
            border-radius: 5px;
            margin-left: -40px;
            width: 23%;
            text-align: center;
            font-size: 20px;
            padding-top: 2px;
        }

        .range-slider {
            margin-bottom: 40px;
        }

        .chart-container {
            width: 300px;
            height: 300px;
            margin: 0 auto;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .chart-text {
            position: absolute;
            text-align: center;
            top: 58%;
            left: 50%;
            transform: translate(-50%, -50%);
            line-height: 25px;
        }

        .chart-text p {
            font-size: 17px !important;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .chart-text p:nth-child(odd) {
            font-weight: 600;
        }

        .chart-text p:nth-child(even) {
            font-weight: 500;
        }

        .cal-div {
            display: flex;
            justify-content: space-between;
        }

        .input-part {
            width: 60%;
            padding: 80px 20px 80px 40px;
        }

        .output-part {
            width: 38%;
            background: #f8f9fe;
            padding-top: 20px;
            border-radius: 8px;
        }

        .loan-calculation {
            padding: 20px;
            margin: 0px !important;
        }

        .loan-calculation li {
            list-style: none;
            display: flex;
            justify-content: space-between;
            margin-bottom: 24px;
            font-size: 18px
        }

        .loan-calculation li:last-child {
            border-top: 1px solid lightgrey;
            padding-top: 18px;
        }

        .output_div input {
            border: 1px solid lightgrey;
        }

        .range-label {
            font-size: 18px;
        }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <section class="calculator-area-2 dark_mode_sec_wrap">
        <div class="calculator-widget-2">
            <div class="cal-div row gy-lg-0 gy-3">
                <div class="col-lg-7 input-part">
                    <div class="single-calculator-widget wow fadeInUp" data-wow-delay="0.1s">
                        <div class="range-label"><?php echo esc_html($loan_label); ?></div>
                        <div class="range-slider">
                            <div class="slider_div">
                                <input type="range" id="loan_range" min="100000" max="100000000" value="100000" class="slider">
                            </div>
                            <div class="output_div">
                                <input type="text" class="output" id="loan_output">
                                <span class="sign">$</span>
                            </div>
                        </div>

                        <div class="range-label"><?php echo esc_html($interest_label); ?></div>
                        <div class="range-slider">
                            <div class="slider_div">
                                <input type="range" id="interest_range" min="7.125" max="100" value="7.125" class="slider">
                            </div>
                            <div class="output_div">
                                <input type="number" class="output" id="interest_output">
                                <span class="sign">%</span>
                            </div>
                        </div>

                        <div class="range-label"><?php echo esc_html($year_label); ?></div>
                        <div class="range-slider">
                            <div class="slider_div">
                                <input type="range" id="year_range" min="1" max="30" value="1" class="slider">
                            </div>
                            <div class="output_div">
                                <input type="number" class="output" id="year_output">
                                <span class="sign">Y</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 pl-lg-35 output-part">
                    <div class="calculator-result-widget wow fadeInUp" data-wow-delay="0.3s">
                        <div class="chart-container">
                            <div class="chart-text">
                                <p>Total Repayment</p>
                                <p class="LoanTotalAmount"></p>
                                <p>Total Interest</p>
                                <p class="InterestPayable"></p>
                            </div>
                            <canvas id="myChart"></canvas>
                        </div>
                        <ul class="loan-calculation list-unstyled">
                            <li>
                                <span class="label">Total Repayment</span>
                                <span class="amount LoanTotalAmount"></span>
                            </li>
                            <li>
                                <span class="label">Interest Payable</span>
                                <span class="amount InterestPayable"></span>
                            </li>
                            <li>
                                <span class="label">Loan Duration</span>
                                <span class="amount LoanTotalDuration"></span>
                            </li>
                            <li>
                                <span class="label">Monthly Payment</span>
                                <span class="amount" id="emiAmount"></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function ($) {
            'use strict';

            $(document).ready(function () {
                function CalculateAmount() {
                    var amount = document.querySelector('#loan_range');
                    var principal = parseFloat(amount.value);
                    var interest = document.querySelector('#interest_range');
                    var annualInterestRate = parseFloat(interest.value / 100);
                    var year = document.querySelector('#year_range');
                    var loanTermInYears = parseFloat(year.value);
                    var monthlyPaymentOutput = document.querySelector("#emiAmount");
                    var totalRepaymentOutput = document.querySelectorAll(".LoanTotalAmount");
                    var interestOutput = document.querySelectorAll(".InterestPayable");
                    var yearOutput = document.querySelector(".LoanTotalDuration");
                    var monthlyInterestRate = annualInterestRate / 12;
                    var numberOfPayments = loanTermInYears * 12;
                    var monthlyPayment = principal * (monthlyInterestRate * Math.pow(1 + monthlyInterestRate, numberOfPayments)) /
                        (Math.pow(1 + monthlyInterestRate, numberOfPayments) - 1);
                    var totalRepayment = monthlyPayment * numberOfPayments;
                    var totalInterestPayable = totalRepayment - principal;
                    yearOutput.innerHTML = loanTermInYears + " Year";
                    monthlyPaymentOutput.innerHTML = "$ " + formatNumberWithCommasTwo(monthlyPayment.toFixed(0));
                    interestOutput.forEach(function (a) {
                        a.innerHTML = "$ " + formatNumberWithCommasTwo(totalInterestPayable.toFixed(0));
                    });
                    totalRepaymentOutput.forEach(function (x) {
                        x.innerHTML = "$ " + formatNumberWithCommasTwo(totalRepayment.toFixed(0));
                    });
                    updateChart(totalInterestPayable.toFixed(0), totalRepayment.toFixed(0));

                    function formatNumberWithCommasTwo(number) {
                        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                }

                var initialData = {
                    labels: ["Total Interest", "Total Repayment"],
                    datasets: [
                        {
                            data: [50, 50],
                            backgroundColor: ["#008000", "#00008b"],
                        },
                    ],
                };

                function createDonutChart(data) {
                    var ctx = document.getElementById("myChart").getContext("2d");
                    return new Chart(ctx, {
                        type: "doughnut",
                        data: data,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: 90,
                            legend: {
                                display: false,
                            },
                        },
                    });
                }

                var myDonutChart = createDonutChart(initialData);

                function updateChart(totalInterest, totalRepayment) {
                    var newData = {
                        labels: ["Total Interest", "Total Repayment"],
                        datasets: [
                            {
                                data: [totalInterest, totalRepayment],
                                backgroundColor: ["#008000", "#00008b"],
                            },
                        ],
                    };
                    myDonutChart.data = newData;
                    myDonutChart.update();
                }

                var loan_slider = document.getElementById("loan_range");
                var loan_output = document.getElementById("loan_output");

                function updateLoanOutput(value) {
                    $("#loan_output").val(formatNumberWithCommas(value));
                    CalculateAmount();
                }

                loan_output.onchange = () => {
                    loan_slider.value = loan_output.value;
                    CalculateAmount();
                };

                $(window).on("load", function () {
                    var initialValue = 100000;
                    updateLoanOutput(initialValue);
                });

                $("#loan_range").on("input", function () {
                    let sliderValue = $(this).val();
                    updateLoanOutput(sliderValue);
                });

                function formatNumberWithCommas(number) {
                    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }

                var interest_slider = document.getElementById("interest_range");
                var interest_output = document.getElementById("interest_output");
                interest_output.value = interest_slider.value;

                interest_slider.oninput = function () {
                    interest_output.value = this.value;
                    CalculateAmount();
                };

                interest_output.onchange = () => {
                    interest_slider.value = interest_output.value;
                    CalculateAmount();
                };

                var year_slider = document.getElementById("year_range");
                var year_output = document.getElementById("year_output");
                year_output.value = year_slider.value;

                year_slider.oninput = function () {
                    year_output.value = this.value;
                    CalculateAmount();
                };

                year_output.onchange = () => {
                    year_slider.value = year_output.value;
                    CalculateAmount();
                };

                window.onload = () => {
                    CalculateAmount();
                };
            });
        })(jQuery);
    </script>
    <?php
}

function loan_calculator_shortcode($atts) {
    $atts = shortcode_atts(array(
        'loan_label' => 'Loan Amount',
        'interest_label' => 'Interest Rate',
        'year_label' => 'Loan Duration',
    ), $atts);

    ob_start();
    loan_calculator($atts['loan_label'], $atts['interest_label'], $atts['year_label']);
    return ob_get_clean();
}

add_shortcode('loan_calculator', 'loan_calculator_shortcode');

function loan_calculator_widget() {
    register_widget('Loan_Calculator_Widget');
}

add_action('widgets_init', 'loan_calculator_widget');

class Loan_Calculator_Widget extends WP_Widget {

    function __construct() {
        parent::__construct(
            'loan_calculator_widget',
            __('Loan Calculator Widget', 'loan_calculator_domain'),
            array('description' => __('A Loan Calculator Widget', 'loan_calculator_domain'))
        );
    }

       public function widget($args, $instance) {
        echo $args['before_widget'];
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        $loan_label = !empty($instance['loan_label']) ? $instance['loan_label'] : 'Loan Amount';
        $interest_label = !empty($instance['interest_label']) ? $instance['interest_label'] : 'Interest Rate';
        $year_label = !empty($instance['year_label']) ? $instance['year_label'] : 'Loan Duration';
        
        loan_calculator($loan_label, $interest_label, $year_label);
        
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Loan Calculator', 'loan_calculator_domain');
        $loan_label = !empty($instance['loan_label']) ? $instance['loan_label'] : 'Loan Amount';
        $interest_label = !empty($instance['interest_label']) ? $instance['interest_label'] : 'Interest Rate';
        $year_label = !empty($instance['year_label']) ? $instance['year_label'] : 'Loan Duration';
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>"
                   name="<?php echo $this->get_field_name('title'); ?>" type="text"
                   value="<?php echo esc_attr($title); ?>"/>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('loan_label'); ?>"><?php _e('Loan Amount Label:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('loan_label'); ?>"
                   name="<?php echo $this->get_field_name('loan_label'); ?>" type="text"
                   value="<?php echo esc_attr($loan_label); ?>"/>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('interest_label'); ?>"><?php _e('Interest Rate Label:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('interest_label'); ?>"
                   name="<?php echo $this->get_field_name('interest_label'); ?>" type="text"
                   value="<?php echo esc_attr($interest_label); ?>"/>
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('year_label'); ?>"><?php _e('Loan Duration Label:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('year_label'); ?>"
                   name="<?php echo $this->get_field_name('year_label'); ?>" type="text"
                   value="<?php echo esc_attr($year_label); ?>"/>
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        $instance['loan_label'] = (!empty($new_instance['loan_label'])) ? strip_tags($new_instance['loan_label']) : 'Loan Amount';
        $instance['interest_label'] = (!empty($new_instance['interest_label'])) ? strip_tags($new_instance['interest_label']) : 'Interest Rate';
        $instance['year_label'] = (!empty($new_instance['year_label'])) ? strip_tags($new_instance['year_label']) : 'Loan Duration';
        return $instance;
    }
}

add_action('widgets_init', function () {
    register_widget('Loan_Calculator_Widget');
});

       
