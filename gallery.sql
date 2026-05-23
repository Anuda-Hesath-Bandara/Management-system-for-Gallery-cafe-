-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2024 at 05:28 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gallery`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_beverages`
--

CREATE TABLE `add_beverages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_beverages`
--

INSERT INTO `add_beverages` (`id`, `name`, `description`, `price`, `category`, `image`) VALUES
(1, 'Ceylon Tea', 'The world-famous tea grown in the central highlands.', 300.00, 'Sri Lankan', 'Ceylon Tea.jpg'),
(2, 'King Coconut Water', 'A refreshing drink from the orange coconut.', 350.00, 'Sri Lankan', 'King Coconut Water.jpg'),
(3, 'Faluda', 'A sweet and colorful drink made with rose syrup, vermicelli, and milk.', 400.00, 'Sri Lankan', 'Faluda.jpg'),
(4, 'Woodapple Juice', 'A tangy and unique juice made from the woodapple fruit.', 350.00, 'Sri Lankan', 'Woodapple Juic.jpg'),
(5, 'Belimal', 'A traditional herbal tea made from the Bael flower.', 300.00, 'Sri Lankan', 'Belimal.jpg'),
(6, 'Toddy', 'A fermented drink made from the sap of palm trees.', 450.00, 'Sri Lankan', 'Toddy.jpg'),
(7, 'Espresso', 'A strong and concentrated coffee.', 300.00, 'Italian', 'Espresso.jpg'),
(8, 'Cappuccino', 'Espresso with steamed milk and milk foam.', 350.00, 'Italian', 'cappucino.jpg'),
(9, 'Aperol Spritz', 'A cocktail made with Aperol, Prosecco, and soda water.', 600.00, 'Italian', 'Aperol Spritz.jpg'),
(10, 'Limoncello', 'A lemon-flavored liqueur from Southern Italy.', 550.00, 'Italian', 'Limoncello.jpg'),
(11, 'Negroni', 'A cocktail made with gin, vermouth rosso, and Campari.', 650.00, 'Italian', 'Negroni.jpg'),
(12, 'Italian Hot Chocolate', 'A thick and rich hot chocolate drink.', 400.00, 'Italian', 'Italian Hot Chocolate.jpg'),
(13, 'Green Tea', 'A staple in Chinese culture, known for its health benefits.', 300.00, 'Chinese', 'Green Tea.jpg'),
(14, 'Bubble Tea', 'A tea-based drink with chewy tapioca balls.', 400.00, 'Chinese', 'Bubble Tea.jpg'),
(15, 'Soy Milk', 'A traditional drink made from soybeans.', 300.00, 'Chinese', 'Soy Milk.jpg'),
(16, 'Baijiu', 'A strong Chinese liquor made from grains.', 700.00, 'Chinese', 'Baijiu.jpg'),
(17, 'Chrysanthemum Tea', 'A floral tea made from chrysanthemum flowers.', 350.00, 'Chinese', 'Chrysanthemum Tea.jpg'),
(18, 'Jasmine Tea', 'Green tea scented with jasmine blossoms.', 350.00, 'Chinese', 'Jasmine Tea.jpg'),
(19, 'Kvass', 'A fermented drink made from rye bread.', 400.00, 'Russian', 'Kvass.jpg'),
(20, 'Medovukha', 'A traditional Russian mead made from honey.', 600.00, 'Russian', 'Medovukha.jpg'),
(21, 'Kompot', 'A sweet beverage made by boiling fruits.', 350.00, 'Russian', 'Kompot.jpg'),
(22, 'Mors', 'A traditional berry drink made from cranberries.', 350.00, 'Russian', 'Mors.jpg'),
(23, 'Samogon', 'A homemade distilled alcoholic beverage.', 400.00, 'Russian', 'Samogon.jpg'),
(24, 'Kefir', 'A fermented milk drink.', 700.00, 'Russian', 'Kefir.jpg'),
(25, 'Masala Chai', 'A spiced tea made with milk and a blend of spices.', 300.00, 'Indian', 'Masala Chai.jpg'),
(26, 'Lassi', 'A yogurt-based drink, available in sweet or salty variants.', 350.00, 'Indian', 'Lassi.jpg'),
(27, 'Filter Coffee', 'A strong and aromatic coffee from South India.', 300.00, 'Indian', 'Filter Coffee.jpg'),
(28, 'Aam Panna', 'A refreshing summer drink made from raw mangoes.', 250.00, 'Indian', 'Aam Panna.jpg'),
(29, 'Nimbu Pani', 'Indian-style lemonade with lime, sugar, and salt.', 300.00, 'Indian', 'Nimbu Pani.jpg'),
(30, 'Thandai', 'A refreshing milk drink flavored with almonds, saffron, and cardamom, popular during festivals.', 400.00, 'Indian', 'Thandai.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `add_desserts`
--

CREATE TABLE `add_desserts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_desserts`
--

INSERT INTO `add_desserts` (`id`, `name`, `description`, `price`, `category`, `image`) VALUES
(1, 'Watalappam', 'Coconut custard pudding made with jaggery, coconut milk, eggs, and spices.', 350.00, 'Sri Lankan', 'Watalappam.jpg'),
(2, 'Kokis', 'Deep-fried, crispy rice flour cookies.', 250.00, 'Sri Lankan', 'Kokis.jpeg'),
(3, 'Kiri Toffee', 'Milk toffee made with condensed milk and sugar.', 300.00, 'Sri Lankan', 'Kiri Toffee.jpg'),
(4, 'Bibikkan', 'Rich coconut cake made with jaggery and spices.', 400.00, 'Sri Lankan', 'Bibikkan.jpg'),
(5, 'Pani Walalu', 'Fried dough coils soaked in treacle syrup.', 250.00, 'Sri Lankan', 'Pani Walalu.jpg'),
(6, 'Aluwa', 'Semolina or rice flour sweets flavored with cardamom and cashews.', 300.00, 'Sri Lankan', 'Aluwa.jpg'),
(7, 'Tiramisu', 'Layered dessert with coffee-soaked ladyfingers, mascarpone cheese, and cocoa.', 500.00, 'Italian', 'Tiramisu.jpg'),
(8, 'Panna Cotta', 'Creamy, chilled dessert made with sweetened cream and gelatin, often served with berry sauce.', 450.00, 'Italian', 'Panna Cotta.jpg'),
(9, 'Cannoli', 'Fried pastry shells filled with sweet ricotta cheese and sometimes chocolate chips or candied fruit.', 400.00, 'Italian', 'Cannoli.jpg'),
(10, 'Gelato', 'Italian-style ice cream, available in various flavors.', 350.00, 'Italian', 'Gelato.jpg'),
(11, 'Zabaglione', 'Light, custard-like dessert made with egg yolks, sugar, and Marsala wine.', 200.00, 'Italian', 'Zabaglione.jpg'),
(12, 'Ricotta Cheesecake', 'Light and creamy cheesecake made with ricotta cheese.', 400.00, 'Italian', 'Ricotta Cheesecake.jpg'),
(13, 'Mango Pudding', 'Smooth and creamy mango-flavored pudding.', 350.00, 'Chinese', 'Mango Pudding.jpg'),
(14, 'Egg Tart', 'Flaky pastry crust filled with sweet egg custard.', 300.00, 'Chinese', 'Egg Tart.jpg'),
(15, 'Fortune Cookies', 'Crisp cookies containing a paper fortune.', 250.00, 'Chinese', 'Fortune Cookies.jpg'),
(16, 'Sesame Balls', 'Deep-fried dough balls filled with sweet red bean paste and coated with sesame seeds.', 350.00, 'Chinese', 'Sesame Balls.jpg'),
(17, 'Almond Jelly', 'Refreshing dessert made with almond-flavored gelatin and fruit cocktail.', 400.00, 'Chinese', 'Almond Jelly.jpg'),
(18, 'Red Bean Soup', 'Sweet soup made with red beans, often served with tapioca pearls.', 350.00, 'Chinese', 'Red Bean Soup.jpg'),
(19, 'Syrniki', 'Fried quark or cottage cheese pancakes, usually served with sour cream, honey, or jam.', 400.00, 'Russian', 'Syrniki.jpeg'),
(20, 'Napoleon Cake', 'Multi-layered pastry filled with custard cream.', 300.00, 'Russian', 'Napoleon Cake.jpg'),
(21, 'Pirozhki', 'Baked or fried buns with various sweet fillings like fruit preserves or sweetened cottage cheese.', 500.00, 'Russian', 'Pirozhki.jpg'),
(22, 'Medovik', 'Honey cake with multiple layers of honey-flavored sponge cake and creamy filling.', 300.00, 'Russian', 'Medovik.jpg'),
(23, 'Kisel', 'Thick, sweet fruit pudding made with berries and cornstarch.', 250.00, 'Russian', 'Kisel.jpg'),
(24, 'Zefir', 'Light and airy confection made from fruit puree, sugar, and egg whites, similar to marshmallows.', 350.00, 'Russian', 'Zefir.jpg'),
(25, 'Gulab Jamun', 'Deep-fried dough balls soaked in sugar syrup.', 300.00, 'Indian', 'Gulab Jamun.jpg'),
(26, 'Rasgulla', 'Soft, spongy cheese balls soaked in sugar syrup.', 200.00, 'Indian', 'Rasgulla.jpg'),
(27, 'Kheer', 'Rice pudding flavored with cardamom, saffron, and nuts.', 350.00, 'Indian', 'Kheer.jpg'),
(28, 'Jalebi', 'Sweet, deep-fried spiral shapes soaked in sugar syrup.', 450.00, 'Indian', 'Jalebi.jpg'),
(29, 'Ladoo', 'Sweet balls made from flour, ghee, and sugar, often flavored with cardamom.', 200.00, 'Indian', 'Ladoo.jpg'),
(30, 'Kulfi', 'Dense and creamy ice cream flavored with pistachios, saffron, or mango.', 150.00, 'Indian', 'Kulfi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `add_dinner`
--

CREATE TABLE `add_dinner` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_dinner`
--

INSERT INTO `add_dinner` (`id`, `name`, `description`, `price`, `category`, `image`) VALUES
(1, 'Chicken Stew', 'Chicken pieces cooked in a thick, spiced coconut milk gravy, served with rice.', 225.00, 'Sri Lankan', 'Chicken Stew.jpg'),
(2, 'Cashew Curry', 'Rich curry made with cashews and coconut milk, served with rice.', 200.00, 'Sri Lankan', 'Cashew Curry.jpg'),
(3, 'Mushroom Curry', 'Mushrooms cooked in a spiced coconut milk gravy, served with rice.', 215.00, 'Sri Lankan', 'Mushroom Curry.jpg'),
(4, 'Beetroot Curry', 'Vibrantly colored curry made with beetroot, spices, and coconut milk, served with rice.', 245.00, 'Sri Lankan', 'Beetroot Curry.jpg'),
(5, 'Dal Curry with Spinach', 'Lentil curry cooked with fresh spinach, served with rice.', 215.00, 'Sri Lankan', 'Dal Curry with Spinach.jpg'),
(6, 'Breadfruit Curry', 'Creamy curry made with breadfruit and coconut milk, served with rice.', 235.00, 'Sri Lankan', 'Breadfruit Curry.jpg'),
(7, 'Spaghetti Carbonara', 'Pasta with a creamy sauce made from eggs, cheese, pancetta, and pepper.', 325.00, 'Italian', 'Spaghetti Carbonara.jpg'),
(8, 'Osso Buco', 'Braised veal shanks cooked with vegetables, white wine, and broth.', 375.00, 'Italian', 'Osso Buco.jpg'),
(9, 'Risotto Milanese', 'Creamy risotto flavored with saffron.', 355.00, 'Italian', 'Risotto Milanese.jpg'),
(10, 'Lasagna Bolognese', 'Layers of pasta with meat sauce, béchamel, and cheese.', 345.00, 'Italian', 'Lasagna Bolognese.jpg'),
(11, 'Peking Duck', 'Crispy roasted duck served with thin pancakes, hoisin sauce, and scallions.', 425.00, 'Chinese', 'Peking Duck.jpg'),
(12, 'Mapo Tofu', 'Spicy and flavorful tofu dish with minced meat, typically served with rice.', 300.00, 'Chinese', 'Mapo Tofu.jpg'),
(13, 'Lion\'s Head Meatballs', 'Large pork meatballs braised with napa cabbage in a savory broth.', 325.00, 'Chinese', 'Lion\'s Head Meatballs.jpg'),
(14, 'Three Cup Chicken', 'Chicken cooked with equal parts soy sauce, rice wine, and sesame oil, along with garlic, ginger, and basil.', 345.00, 'Chinese', 'Three Cup Chicken.jpg'),
(15, 'Twice-Cooked Pork', 'Pork belly that is first simmered, then stir-fried with garlic, ginger, and spicy bean paste.', 375.00, 'Chinese', 'Twice-Cooked Pork.jpg'),
(16, 'Sichuan Boiled Fish', 'Fish fillets poached in a spicy and numbing Sichuan peppercorn broth.', 385.00, 'Chinese', 'Sichuan Boiled Fish.jpg'),
(17, 'Soljanka', 'Thick and hearty soup made with assorted meats, vegetables, and pickles.', 375.00, 'Russian', 'Soljanka.jpg'),
(18, 'Beef Stroganoff', 'Sautéed beef strips in a creamy mushroom sauce, served with noodles or rice.', 395.00, 'Russian', 'Beef Stroganoff.jpg'),
(19, 'Pelmeni', 'Russian dumplings filled with minced meat, served with sour cream.', 325.00, 'Russian', 'Pelmeni.jpg'),
(20, 'Borscht', 'A beet soup with a tangy flavor, often served with sour cream and dill.', 345.00, 'Russian', 'Borscht.jpg'),
(21, 'Shashlik', 'Skewered and grilled marinated meat, typically served with fresh vegetables and sauces.', 375.00, 'Russian', 'Shashlik.jpg'),
(22, 'Kholodets', 'Chilled meat jelly made with gelatin and various meats, traditionally served as an appetizer.', 355.00, 'Russian', 'Kholodets.jpg'),
(23, 'Butter Chicken', 'Tender chicken pieces cooked in a creamy tomato-based sauce with a blend of spices.', 375.00, 'Indian', 'Butter Chicken.jpg'),
(24, 'Palak Paneer', 'Indian cottage cheese cubes cooked in a spiced spinach sauce.', 345.00, 'Indian', 'Palak Paneer.jpg'),
(25, 'Rogan Josh', 'Spiced lamb curry made with a rich, aromatic gravy.', 385.00, 'Indian', 'Rogan Josh.jpg'),
(26, 'Chole Bhature', 'Spicy chickpea curry served with deep-fried bread.', 325.00, 'Indian', 'Chole Bhature.jpg'),
(27, 'Biryani', 'Fragrant rice dish cooked with meat or vegetables and a blend of aromatic spices.', 375.00, 'Indian', 'Biryani.jpg'),
(28, 'Dal Makhani', 'Slow-cooked black lentils in a creamy tomato-based sauce.', 345.00, 'Indian', 'Dal Makhani.jpg'),
(29, 'Tandoori Chicken', 'Chicken marinated in yogurt and spices, then cooked in a tandoor oven.', 350.00, 'Indian', 'tandoori.jpg'),
(30, 'Malai Kofta', 'Deep-fried vegetable balls in a creamy tomato-based sauce.', 325.00, 'Indian', 'kofta.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `add_foods`
--

CREATE TABLE `add_foods` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_foods`
--

INSERT INTO `add_foods` (`id`, `name`, `description`, `price`, `category`, `image`) VALUES
(1, 'Milk Rice', 'Coconut milk rice, typically served with lunu miris or fish curry.', 150.00, 'Sri Lankan', 'Milk Rice.jpg'),
(2, 'Hoppers', 'Bowl-shaped pancakes made from fermented rice flour and coconut milk, often enjoyed with a fried egg in the center.', 200.00, 'Sri Lankan', 'Hoppers.jpg'),
(3, 'String Hoppers', 'Steamed rice noodles usually served with coconut sambol and dhal curry.', 180.00, 'Sri Lankan', 'String Hoppers.jpg'),
(4, 'Pittu', 'Steamed cylinders of rice flour and coconut. Often made from coconut milk and spices.', 190.00, 'Sri Lankan', 'Pittu.jpg'),
(5, 'Roti', 'Coconut flatbread served with chili paste or curry.', 160.00, 'Sri Lankan', 'Roti.jpg'),
(6, 'Kola Kenda', 'A nutritious porridge made with a blend of rice, herbs, and greens, often served with coconut milk and jaggery.', 200.00, 'Sri Lankan', 'Kola Kanda.jpg'),
(7, 'Cappuccino and Cornetto', 'A classic Italian breakfast, consisting of a frothy cappuccino paired with a cornetto.', 350.00, 'Italian', 'Cappuccino and Cornetto.jpg'),
(8, 'Margherita Pizza', 'A simple pizza topped with tomato, mozzarella, and basil.', 400.00, 'Italian', 'Margherita Pizza.jpg'),
(9, 'Croissant', 'A buttery, flaky pastry often enjoyed with coffee.', 250.00, 'Italian', 'Croissant.jpg'),
(10, 'Fette Biscottate with Marmellata', 'Toasted slices of bread (fette biscottate) spread with butter and marmalade or jam.', 180.00, 'Italian', 'Fette Biscottate with Marmellata.jpg'),
(11, 'Pane, Burro e Marmellata', 'Fresh bread with butter and a selection of jams or marmalades.', 200.00, 'Italian', 'Pane, Burro e Marmellata.jpg'),
(12, 'Yogurt and Fresh Fruit', 'A light option of yogurt accompanied by fresh seasonal fruits, sometimes topped with honey or granola.', 180.00, 'Italian', 'Yogurt and Fresh Fruit.jpg'),
(13, 'Congee', 'Rice porridge typically served with savory toppings.', 220.00, 'Chinese', 'Congee.jpg'),
(14, 'Dim Sum', 'Assorted dumplings and buns served with dipping sauces.', 350.00, 'Chinese', 'Dim Sum.jpg'),
(15, 'Spring Rolls', 'Crispy rolls filled with vegetables or meat.', 270.00, 'Chinese', 'Spring Rolls.jpg'),
(16, 'Youtiao', 'Deep-fried dough sticks, often enjoyed with soy milk or congee.', 150.00, 'Chinese', 'Youtiao.jpg'),
(17, 'Jianbing', 'A type of Chinese crepe made with a batter of wheat and mung bean flour, filled with egg, scallions, cilantro, hoisin sauce, and chili paste.', 200.00, 'Chinese', 'Jianbing.jpg'),
(18, 'Baozi', 'Steamed buns filled with a variety of fillings such as pork, vegetables, or sweet red bean paste.', 180.00, 'Chinese', 'Baozi.jpg'),
(19, 'Buttermilk Pancakes', 'Fluffy pancakes made with buttermilk, often served with butter and syrup or jam.', 220.00, 'Russian', 'Buttermilk Pancakes.jpg'),
(20, 'Syrniki', 'Russian cheese pancakes made from cottage cheese, often served with sour cream and jam.', 250.00, 'Russian', 'Syrniki.jpg'),
(21, 'Kasha', 'Hearty porridge made from various grains such as buckwheat, often served with milk or butter.', 180.00, 'Russian', 'Kasha.jpg'),
(22, 'Buckwheat Pancakes', 'Nutty and savory pancakes made from buckwheat flour, typically enjoyed with honey or jam.', 200.00, 'Russian', 'Buckwheat Pancakes.jpg'),
(23, 'Rye Bread', 'Traditional Russian bread made from rye flour, often enjoyed with butter or cheese.', 150.00, 'Russian', 'Rye Bread.jpg'),
(24, 'Russian Tea', 'A strong and flavorful tea, often enjoyed with sugar and lemon.', 120.00, 'Russian', 'Russian Tea.jpg'),
(25, 'Dosa', 'Crispy rice crepes served with sambar and chutney.', 220.00, 'Indian', 'Dosa.jpg'),
(27, 'Paratha', 'Layered flatbread often stuffed with vegetables or meat.', 230.00, 'Indian', 'Paratha.jpg'),
(28, 'Puri', 'Deep-fried bread typically served with a spicy potato curry or chickpea curry.', 210.00, 'Indian', 'Puri.jpg'),
(29, 'Chole Bhature', 'Fried bread (bhature) served with a spicy chickpea curry (chole).', 250.00, 'Indian', 'Chole Bhature.jpg'),
(30, 'Poha', 'Flattened rice cooked with spices, peanuts, and sometimes vegetables, often served with a side of yogurt.', 190.00, 'Indian', 'Poha.jpg'),
(31, 'psj\r\n', 'Flattened rice cooked with spices, peanuts, and sometimes vegetables, often served with a side of yogurt.', 190.00, 'Indian', 'Poha.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `add_lunch`
--

CREATE TABLE `add_lunch` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_lunch`
--

INSERT INTO `add_lunch` (`id`, `name`, `description`, `price`, `category`, `image`) VALUES
(1, 'Rice and Fish Curry with Pol Sambol', 'A staple dish with steamed rice, spicy fish curry, and coconut sambol.', 120.00, 'Sri Lankan', 'Rice and Fish Curry with Pol Sambol.jpg'),
(2, 'Jackfruit Curry', 'Tender jackfruit pieces cooked in a rich, spiced coconut milk gravy, served with rice.', 150.00, 'Sri Lankan', 'Jackfruit Curry.jpg'),
(3, 'Hath Maluwa', 'A curry made with seven different types of vegetables, cooked with spices and coconut milk.', 200.00, 'Sri Lankan', 'Hath Maluwa.jpg'),
(4, 'Mango Curry', 'Ripe or unripe mangoes cooked in a spiced coconut milk gravy, served with rice.', 180.00, 'Sri Lankan', 'Mango Curry.jpg'),
(5, 'Polos Curry', 'Young jackfruit pieces cooked in a spicy, tangy curry, served with rice.', 220.00, 'Sri Lankan', 'Polos Curry.jpg'),
(6, 'Fish Ambul Thiyal', 'Sour fish curry made with chunks of fish, cooked with spices and dried goraka.', 200.00, 'Sri Lankan', 'Fish Ambul Thiyal.jpg'),
(7, 'Pasta Carbonara', 'A classic pasta dish made with eggs, cheese, pancetta, and pepper.', 300.00, 'Italian', 'Pasta Carbonara.jpg'),
(8, 'Margherita Pizza', 'A simple pizza topped with tomatoes, mozzarella cheese, and fresh basil.', 250.00, 'Italian', 'Margherita Pizza.jpg'),
(9, 'Caprese Salad', 'A fresh salad made with slices of tomato, mozzarella cheese, fresh basil, olive oil, and balsamic vinegar.', 180.00, 'Italian', 'Caprese Salad.jpg'),
(10, 'Lasagna', 'Layers of pasta, meat sauce, béchamel, and cheese, baked until bubbly and golden.', 350.00, 'Italian', 'Lasagna.jpg'),
(11, 'Risotto', 'Creamy rice dish cooked with broth, often flavored with saffron, mushrooms, or seafood.', 200.00, 'Italian', 'Risotto.jpg'),
(12, 'Osso Buco', 'Braised veal shanks cooked with vegetables, white wine, and broth, typically served with gremolata and risotto.', 450.00, 'Italian', 'Osso Buco.jpg'),
(13, 'Kung Pao Chicken', 'Spicy stir-fry dish made with chicken, peanuts, vegetables, and chili peppers, served with steamed rice.', 250.00, 'Chinese', 'Kung Pao Chicken.jpg'),
(14, 'Sweet and Sour Pork', 'Deep-fried pork pieces coated in a tangy sweet and sour sauce, served with rice.', 270.00, 'Chinese', 'Sweet and Sour Pork.jpg'),
(15, 'Chow Mein', 'Stir-fried noodles with vegetables, meat (chicken, beef, or shrimp), and soy sauce.', 200.00, 'Chinese', 'Chow Mein.jpg'),
(16, 'Dim Sum', 'Assorted small bite-sized dishes, including dumplings, buns, and rolls, often served with tea.', 300.00, 'Chinese', 'Dim Sum.jpg'),
(17, 'Hot Pot', 'A communal meal where diners cook various ingredients like meat, seafood, and vegetables in a simmering pot of broth at the table.', 350.00, 'Chinese', 'Hot Pot.jpg'),
(18, 'Spring Rolls', 'Crispy rolls filled with vegetables and/or meat.', 150.00, 'Chinese', 'Spring Rolls.jpg'),
(19, 'Borscht', 'A beetroot soup often served with sour cream, featuring beef or pork and vegetables.', 250.00, 'Russian', 'Borscht.jpg'),
(20, 'Pelmeni', 'Dumplings filled with minced meat, often served with sour cream and herbs.', 300.00, 'Russian', 'Pelmeni.jpg'),
(21, 'Beef Stroganoff', 'Tender strips of beef cooked in a creamy mushroom sauce, typically served with rice or noodles.', 350.00, 'Russian', 'Beef Stroganoff.jpg'),
(22, 'Cabbage Rolls', 'Cabbage leaves stuffed with a mixture of meat and rice, simmered in tomato sauce.', 300.00, 'Russian', 'Cabbage Rolls.jpg'),
(23, 'Salmon Patties', 'Fried patties made from fresh salmon, often served with a side of salad or potatoes.', 350.00, 'Russian', 'Salmon Patties.jpg'),
(24, 'Shashlik', 'Skewered and grilled marinated meat, typically served with fresh vegetables and sauces.', 250.00, 'Russian', 'Shashlik.jpg'),
(25, 'Chicken Tikka Masala', 'Grilled chicken pieces simmered in a creamy, spiced tomato sauce.', 350.00, 'Indian', 'Chicken Tikka Masala.jpg'),
(26, 'Palak Paneer', 'Paneer cheese cooked with spinach and spices, served with naan or rice.', 300.00, 'Indian', 'Palak Paneer.jpg'),
(27, 'Biryani', 'Aromatic rice dish with marinated meat or vegetables, cooked with spices and herbs.', 350.00, 'Indian', 'Biryani.jpg'),
(28, 'Dal Tadka', 'Cooked lentils seasoned with spices and tempered with ghee and aromatic spices.', 250.00, 'Indian', 'Dal Tadka.jpg'),
(29, 'Rogan Josh', 'A fragrant curry with tender pieces of lamb, flavored with a mix of spices.', 400.00, 'Indian', 'Rogan Josh.jpg'),
(30, 'Dal Makhani', 'Slow-cooked black lentils in a creamy tomato-based sauce.', 470.00, 'Indian', 'Dal Makhani.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `FeedbackID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `FeedbackDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Rating` int(11) DEFAULT NULL CHECK (`Rating` between 1 and 5),
  `Comments` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`FeedbackID`, `CustomerID`, `FeedbackDate`, `Rating`, `Comments`) VALUES
(1, 1, '2024-08-07 08:47:08', 5, 'Excellent service, very satisfied!'),
(2, 2, '2024-08-07 08:47:08', 4, 'Good experience, but the wait was a bit long.'),
(3, 3, '2024-08-07 08:47:08', 3, 'Average experience, room for improvement.'),
(4, 4, '2024-08-07 08:47:08', 2, 'Not satisfied, the product did not meet expectations.'),
(5, 5, '2024-08-07 08:47:08', 1, 'Very disappointed with the service.');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `date_added` date NOT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `quantity`, `unit_price`, `supplier`, `date_added`, `last_updated`) VALUES
(1, 'Tomato', 100, 2.50, 'Fresh Farms', '2024-01-01', '2024-01-01 04:30:00'),
(2, 'Pasta', 50, 1.20, 'Pasta World', '2024-01-05', '2024-01-05 04:30:00'),
(3, 'Chocolate', 30, 5.00, 'Sweet Treats', '2024-01-07', '2024-01-07 04:30:00'),
(4, 'Olive Oil', 40, 7.00, 'Golden Harvest', '2024-01-02', '2024-01-02 04:30:00'),
(5, 'Garlic', 200, 1.00, 'Spice Corner', '2024-01-03', '2024-01-03 04:30:00'),
(6, 'Chicken Breast', 80, 9.00, 'Meat Masters', '2024-01-04', '2024-01-04 04:30:00'),
(7, 'Cheddar Cheese', 60, 4.50, 'Dairy Delight', '2024-01-06', '2024-01-06 04:30:00'),
(8, 'Lettuce', 150, 1.50, 'Green Fields', '2024-01-08', '2024-01-08 04:30:00'),
(9, 'Bread Loaf', 120, 2.00, 'Baker’s Choice', '2024-01-09', '2024-01-09 04:30:00'),
(10, 'Cream', 70, 3.00, 'Dairy Delight', '2024-01-11', '2024-01-11 04:30:00'),
(11, 'Pineapple', 90, 3.50, 'Tropical Fruits', '2024-01-12', '2024-01-12 04:30:00'),
(12, 'Butter', 55, 3.75, 'Farm Fresh', '2024-01-13', '2024-01-13 04:30:00'),
(13, 'Bell Peppers', 85, 2.75, 'Veggie Valley', '2024-01-14', '2024-01-14 04:30:00'),
(14, 'Salmon Fillets', 40, 12.00, 'Seafood Haven', '2024-01-15', '2024-01-15 04:30:00'),
(15, 'Eggs', 200, 0.25, 'Farm Fresh', '2024-01-16', '2024-01-16 04:30:00'),
(16, 'Yogurt', 75, 2.50, 'Dairy Delight', '2024-01-17', '2024-01-17 04:30:00'),
(17, 'Beef Steak', 50, 15.00, 'Meat Masters', '2024-01-18', '2024-01-18 04:30:00'),
(18, 'Apples', 100, 2.00, 'Fruit Basket', '2024-01-19', '2024-01-19 04:30:00'),
(19, 'Onions', 150, 1.30, 'Veggie Valley', '2024-01-20', '2024-01-20 04:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `permission_id` int(11) NOT NULL,
  `permission_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`permission_id`, `permission_name`) VALUES
(1, 'create'),
(3, 'delete'),
(2, 'edit'),
(4, 'view');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `report_date` date NOT NULL,
  `report_content` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `report_date`, `report_content`, `submitted_at`) VALUES
(1, '2024-08-13', 'This is a sample report content for August 13, 2024.', '2024-08-10 03:11:52'),
(2, '2024-08-14', 'This is a sample report content for August 14, 2024.', '2024-08-10 03:11:52'),
(3, '2024-08-10', 'This is a sample report content for August 10, 2024.', '2024-08-10 03:11:52'),
(4, '2024-08-11', 'This is a sample report content for August 11, 2024.', '2024-08-10 03:11:52'),
(5, '2024-08-12', 'This is a sample report content for August 12, 2024.', '2024-08-10 03:11:52');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `ReservationID` int(11) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `PhoneNumber` varchar(15) NOT NULL,
  `ReservationDate` date NOT NULL,
  `ReservationTime` time NOT NULL,
  `NumberOfGuests` int(11) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`ReservationID`, `CustomerName`, `PhoneNumber`, `ReservationDate`, `ReservationTime`, `NumberOfGuests`, `CreatedAt`) VALUES
(1, 'Nadil', '0703072156', '2024-08-14', '16:00:00', 3, '2024-08-07 09:19:27'),
(2, 'Nadil', '0703072156', '2024-08-14', '16:00:00', 3, '2024-08-07 09:20:50'),
(3, 'Nadil', '0703072156', '2024-08-14', '16:00:00', 3, '2024-08-07 09:20:54'),
(4, 'b', '88', '2024-08-05', '11:11:00', 4, '2024-08-08 10:39:09');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `ShiftID` int(11) NOT NULL,
  `ShiftName` varchar(50) NOT NULL,
  `StartTime` time NOT NULL,
  `EndTime` time NOT NULL,
  `ShiftDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`ShiftID`, `ShiftName`, `StartTime`, `EndTime`, `ShiftDate`) VALUES
(1, 'Morning Shift', '08:00:00', '16:00:00', '2024-08-07'),
(2, 'Evening Shift', '16:00:00', '00:00:00', '2024-08-07'),
(3, 'Night Shift', '00:00:00', '08:00:00', '2024-08-07'),
(4, 'Early Morning Shift', '05:00:00', '13:00:00', '2024-08-08'),
(5, 'Afternoon Shift', '13:00:00', '21:00:00', '2024-08-08'),
(6, 'Late Evening Shift', '21:00:00', '05:00:00', '2024-08-08');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `hire_date` date NOT NULL,
  `position` varchar(50) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `first_name`, `last_name`, `email`, `phone_number`, `hire_date`, `position`, `department`, `salary`, `address`) VALUES
(1, 'Anuradha', 'Perera', 'anuradha.perera@colombogallerycafe.com', '555-3001', '2024-01-10', 'Cafe Manager', 'Management', 85000.00, '12 Gallery Road, Colombo kandy'),
(2, 'Ashani', 'Kumara', 'ashani.kumara@colombogallerycafe.com', '555-3002', '2024-02-15', 'Barista', 'Cafe', 50000.00, '34 Art Street, Colombo'),
(3, 'Nihal', 'Jayasinha', 'nihal.jayasinha@colombogallerycafe.com', '555-3003', '2024-03-05', 'Chef', 'Kitchen', 70000.00, '56 Craft Lane, Colombo'),
(4, 'Shihan', 'Game', 'shihan.game@colombogallerycafe.com', '555-3004', '2024-04-20', 'Waiter', 'Service', 45000.00, '78 Design Avenue, Colombo'),
(5, 'Aruni', 'Dasanayake', 'aruni.dasanayake@colombogallerycafe.com', '555-3005', '2024-05-25', 'Cashier', 'Front Desk', 48000.00, '90 Artisan Street, Colombo'),
(6, 'Nadeesh', 'Janaka', 'nadeesh.janaka@colombogallerycafe.com', '555-3006', '2024-06-10', 'Dishwasher', 'Kitchen', 40000.00, '123 Gallery Road, Colombo'),
(7, 'Chulani', 'Senevirathna', 'chulani.senevirathna@colombogallerycafe.com', '555-3007', '2024-07-15', 'Receptionist', 'Front Desk', 52000.00, '34 Art Street, Colombo'),
(8, 'Rahal', 'Thushara', 'rahal.thushara@colombogallerycafe.com', '555-3008', '2024-08-05', 'Assistant Chef', 'Kitchen', 65000.00, '56 Craft Lane, Colombo'),
(9, 'Nehaali', 'Mulanake', 'nehaali.mulanake@colombogallerycafe.com', '555-3009', '2024-09-20', 'Cleaner', 'Maintenance', 42000.00, '78 Design Avenue, Colombo'),
(10, 'Dhanush', 'Lakshman', 'dhanush.lakshman@colombogallerycafe.com', '555-3010', '2024-10-01', 'Marketing Coordinator', 'Marketing', 60000.00, '90 Artisan Street, Colombo');

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `TableID` int(11) NOT NULL,
  `TableNumber` int(11) NOT NULL,
  `Seats` int(11) NOT NULL,
  `Status` enum('Available','Reserved','Occupied') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`TableID`, `TableNumber`, `Seats`, `Status`) VALUES
(1, 1, 4, 'Available'),
(2, 2, 2, 'Available'),
(3, 3, 6, 'Available'),
(4, 4, 2, 'Available'),
(5, 1, 4, 'Available'),
(6, 2, 2, 'Available'),
(7, 3, 6, 'Occupied'),
(8, 4, 4, 'Reserved'),
(9, 5, 2, 'Available'),
(10, 6, 6, 'Occupied');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_beverages`
--
ALTER TABLE `add_beverages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_desserts`
--
ALTER TABLE `add_desserts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_dinner`
--
ALTER TABLE `add_dinner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_foods`
--
ALTER TABLE `add_foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_lunch`
--
ALTER TABLE `add_lunch`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`FeedbackID`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`permission_id`),
  ADD UNIQUE KEY `permission_name` (`permission_name`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`ReservationID`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`ShiftID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`TableID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_beverages`
--
ALTER TABLE `add_beverages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `add_desserts`
--
ALTER TABLE `add_desserts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `add_dinner`
--
ALTER TABLE `add_dinner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `add_foods`
--
ALTER TABLE `add_foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT for table `add_lunch`
--
ALTER TABLE `add_lunch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `FeedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `ReservationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `ShiftID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `TableID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
