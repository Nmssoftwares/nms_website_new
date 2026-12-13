<?php

return [
    [
        'id' => 'embedded-firmware-hardware',
        'icon' => 'cpu',
        'title' => 'Embedded Firmware & Hardware Engineering',
        'description' => 'Develop and maintain embedded firmware, design PCBs, and bring new boards and peripherals into operation.',
        'highlights' => ['STM32, bare-metal C/C++ and RTOS', 'PCB design and board bring-up', 'POS firmware and protocol debugging'],
        'details' => [
            'Embedded firmware development and consulting' => 'Develop bare-metal and RTOS-based applications in C/C++ for STM32 and other project-supported microcontrollers. Design firmware architecture, write device drivers and hardware abstraction layers, integrate peripherals, tune performance, and troubleshoot, maintain, or extend existing firmware.',
            'PCB design and hardware integration' => 'Develop schematics and PCB layouts, select components, and review MCU, MPU, peripheral, and sensor interface designs. Support board bring-up, hardware and firmware integration, prototype validation, and board-level debugging.',
            'LCD programming and display bring-up' => 'Initialize LCD and TFT display controllers, integrate the display interface and backlight with the target firmware, and develop branded startup screens, device status views, and diagnostic interfaces.',
            'POS device firmware development' => 'Develop, bring up, and debug firmware for point-of-sale hardware. Integrate POS peripherals and SDKs, implement application-to-device communication over UART, SPI, I2C, and USB, and support firmware maintenance, reliability improvements, and feature updates.',
            'Embedded protocol development and debugging' => 'Implement SPI drivers and integrate I2C, UART, USB host and device interfaces, and Modbus RTU/TCP. Diagnose Ethernet and serial communication with register-level inspection and logic analyzer traces to investigate timing, synchronization, and data integrity.',
        ],
    ],
    [
        'id' => 'embedded-linux-ethernet',
        'icon' => 'code',
        'title' => 'Embedded Linux, BSP & Ethernet Integration',
        'description' => 'Customize Linux board support packages and bring up peripherals and Ethernet on STM32MP13 and NXP i.MX platforms.',
        'highlights' => ['Kernel, Device Tree and Yocto', 'STM32MP13, NXP i.MX93 and i.MX8', 'MAC-to-PHY bring-up and link diagnostics'],
        'details' => [
            'Embedded Linux and BSP development' => 'Support bootloader and board bring-up, configure the Linux kernel and Device Tree, integrate device drivers, enable hardware peripherals, and develop embedded Linux applications. Customize Yocto builds and debug board support on STM32MP13, NXP i.MX93, and NXP i.MX8.',
            'Ethernet PHY and network interface integration' => 'Integrate the LAN8720A 10/100 Ethernet PHY with compatible MCU MACs over RMII. For STM32MP13, NXP i.MX93, and i.MX8, configure and validate the MAC-to-PHY interface, Linux Ethernet driver, and Device Tree for the selected SoC and board. Debug RMII or RGMII where supported, and check PHY reset, reference clocks, MDIO/MDC, link negotiation, and network connectivity.',
        ],
    ],
    [
        'id' => 'industrial-iot-metering',
        'icon' => 'globe',
        'title' => 'Industrial IoT, Zigbee & Smart Metering',
        'description' => 'Build gateways that acquire sensor or meter data and connect industrial devices to remote systems.',
        'highlights' => ['Industrial gateway firmware and Linux', 'Ethernet and remote device connectivity', 'Zigbee networks and smart metering'],
        'details' => [
            'Industrial IoT gateway development' => 'Define custom gateway architecture and develop MCU firmware or embedded Linux applications. Integrate industrial interfaces and Ethernet, acquire and process sensor data, connect remote devices, and diagnose gateway performance and connectivity.',
            'Zigbee and smart metering' => 'Develop and debug Zigbee communications, configure wireless sensor networks, and troubleshoot connectivity. Integrate metering firmware and interfaces for data collection, gateway communication, and smart energy monitoring applications.',
        ],
    ],
    [
        'id' => 'automotive-ev-charging',
        'icon' => 'bolt',
        'title' => 'Automotive, EV Charging & OCPP Development',
        'description' => 'Develop and troubleshoot firmware and backend communication for AC chargers serving four-wheel EVs.',
        'highlights' => ['AC EV charger firmware and diagnostics', 'OCPP 1.6J and OCPP 2.0', 'WebSocket messaging and session diagnostics'],
        'details' => [
            'EV charger firmware and controller integration' => 'Develop and validate charger firmware, integrate charger controller interfaces, and investigate connectivity, session behavior, and firmware faults on four-wheeler AC EV chargers.',
            'OCPP development and debugging' => 'Develop and troubleshoot OCPP 1.6J and OCPP 2.0 implementations against their respective specifications. Integrate charger-to-backend communication, inspect WebSocket messages, and trace protocol exchanges for charging session diagnostics.',
        ],
    ],
    [
        'id' => 'camera-image-processing',
        'icon' => 'camera',
        'title' => 'Camera, CMOS Sensor & Image Processing',
        'description' => 'Bring up CMOS and USB cameras and build embedded Linux pipelines for image capture, processing, and streaming.',
        'highlights' => ['NXP i.MX93 CMOS sensor integration', 'Linux V4L2 and camera SDKs', 'Raw frame processing and enhancement'],
        'details' => [
            'CMOS image sensor and camera integration' => 'Bring up CMOS sensors on NXP i.MX93, configure camera interfaces, and integrate USB cameras. Debug Linux camera drivers and V4L2 pipelines, develop or customize camera SDKs, and build preview, capture, and streaming applications. Trace frame delivery and performance issues across hardware and software.',
            'Embedded image enhancement and processing' => 'Acquire and manipulate raw frames, convert formats, and integrate background subtraction, noise reduction, cropping, resizing, and downsampling into camera pipelines. Develop C/C++ image-processing applications on Linux with libraries selected for the target and tune image quality and processing performance.',
        ],
    ],
    [
        'id' => 'motor-sensors-robotics',
        'icon' => 'workflow',
        'title' => 'Motor Control, Industrial Sensors & Robotics',
        'description' => 'Integrate motor drivers, industrial sensors, and robotic arm peripherals with embedded controllers.',
        'highlights' => ['BLDC driver bring-up and PWM control', 'Industrial sensor acquisition and calibration', 'Robotic arm actuator interfaces'],
        'details' => [
            'BLDC motor control and driver integration' => 'Bring up and validate driver boards, develop motor controller firmware for speed and direction control, integrate Hall sensor feedback, and troubleshoot PWM signals, driver interfaces, and firmware behavior.',
            'Industrial sensors and robotics applications' => 'Integrate temperature, pressure, motion, and proximity sensors over I2C, SPI, UART, or Modbus as applicable. Implement acquisition, filtering, and calibration support, develop embedded controllers for automation, and integrate robotic arm peripherals, actuators, and their communication interfaces.',
        ],
    ],
];
