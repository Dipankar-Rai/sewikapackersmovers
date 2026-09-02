-- ---------------------------------------------------------------------------
-- Sewika Packers and Movers — demo content for local development
-- ---------------------------------------------------------------------------
-- Run AFTER db/sewikapm-schema.sql. Gives the reviews, blog and gallery
-- pages something to display, so they can be checked visually.
--
--   mysql -u root < db/seed-demo.sql
--
-- Safe to re-run: each block clears its own demo rows first.
-- Do NOT run this against production.
-- ---------------------------------------------------------------------------

USE `sewikapm`;

-- --- reviews ---------------------------------------------------------------
DELETE FROM `reviews` WHERE `email` LIKE '%@example.com';
INSERT INTO `reviews` (`name`, `email`, `r_title`, `r_desc`, `stars`, `status`) VALUES
  ('Ananya Sharma', 'ananya@example.com', 'Careful and on time',
   'Everything arrived exactly as it left, down to the crockery. The crew labelled every carton by room, which made unpacking painless.', 5, 1),
  ('Rahul Kapoor', 'rahul@example.com', 'The price did not move',
   'The quote did not change by a rupee. I had been warned about hidden loading charges, and there were simply none.', 5, 1),
  ('Meera Pillai', 'meera@example.com', 'Office move over a weekend',
   'We were live again on Monday morning. Two monitors needed re-cabling, handled without fuss.', 4, 1),
  ('Devansh Nair', 'devansh@example.com', 'Bike arrived unmarked',
   'My bike was crated properly rather than just strapped to a rail. Not a single scratch.', 5, 1);

-- --- blog ------------------------------------------------------------------
DELETE FROM `blog` WHERE `author` = 'Sewika Team';
INSERT INTO `blog` (`title`, `description`, `author`, `date`, `time`, `tags`) VALUES
  ('How to prepare your home for moving day',
   '<p>Start packing non-essentials two weeks ahead, label every carton by the room it belongs to, and keep documents and valuables with you rather than on the truck.</p><p>Defrost the fridge the night before, and photograph the back of your TV and desktop before unplugging anything.</p>',
   'Sewika Team', '2026-08-01', '10:00', 'moving,tips'),
  ('What actually affects the cost of a move',
   '<p>Distance matters less than most people expect. Volume, floor level, lift availability and packing materials usually account for more of the final figure.</p>',
   'Sewika Team', '2026-08-06', '12:30', 'pricing,moving');

-- --- gallery ---------------------------------------------------------------
-- Gallery::photo_gallery() filters on album_name = 'gallery'.
DELETE FROM `gallery` WHERE `album_name` = 'gallery';
INSERT INTO `gallery` (`album_name`, `title`, `image`) VALUES
  ('gallery', 'Packing in progress', 'about1.webp'),
  ('gallery', 'Loading the truck',   'gallery1.webp'),
  ('gallery', 'Vehicle transport',   'car.jpg');
