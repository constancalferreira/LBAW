DO $do$
DECLARE 
    --s text := COALESCE(current_setting('app.schema', true), 'lbaw2542');
    s text := COALESCE(current_setting('app.schema', true), 'thingy');
BEGIN 
    -- identifiers require dynamic SQL
    EXECUTE format('DROP SCHEMA IF EXISTS %I CASCADE', s);
    EXECUTE format('CREATE SCHEMA IF NOT EXISTS %I', s);
    
    -- set search_path for the rest of the script
    PERFORM set_config('search_path', format('%I, public', s), false);
END $do$ LANGUAGE plpgsql;

-- Drop indexes
DROP INDEX IF EXISTS auction_end_date CASCADE;
DROP INDEX IF EXISTS bid_auction CASCADE;
DROP INDEX IF EXISTS auction_owner CASCADE;
DROP INDEX IF EXISTS auction_search CASCADE;
DROP INDEX IF EXISTS idx_autobid_auction CASCADE;

-- Drop functions
DROP FUNCTION IF EXISTS trg_auction_search_update() CASCADE;
DROP FUNCTION IF EXISTS trg_bid_before_insert_or_update() CASCADE;
DROP FUNCTION IF EXISTS trg_bid_after_insert() CASCADE;
DROP FUNCTION IF EXISTS trg_auction_before_update() CASCADE;
DROP FUNCTION IF EXISTS trg_image_before_insert() CASCADE;
DROP FUNCTION IF EXISTS trg_attribute_before_insert() CASCADE;
DROP FUNCTION IF EXISTS trg_bid_check_auction_open() CASCADE;
DROP FUNCTION IF EXISTS trg_anonymize_user_data() CASCADE;
DROP FUNCTION IF EXISTS trg_anonymize_admin_data() CASCADE;
DROP FUNCTION IF EXISTS trg_owner_edit_restriction() CASCADE;
DROP FUNCTION IF EXISTS trg_prevent_duplicate_highest_bid() CASCADE;
DROP FUNCTION IF EXISTS trg_deduct_credit_on_bid() CASCADE;
DROP FUNCTION IF EXISTS trg_refund_previous_bidder() CASCADE;
DROP FUNCTION IF EXISTS trg_close_auction_on_end_date() CASCADE;
DROP FUNCTION IF EXISTS trg_transfer_bid_amount_on_close() CASCADE;
DROP FUNCTION IF EXISTS trg_update_user_rating() CASCADE;

-- Drop triggers
DROP TRIGGER IF EXISTS auction_search_update ON auction CASCADE;

DROP TRIGGER IF EXISTS bid_before_ins_up ON bid CASCADE;
DROP TRIGGER IF EXISTS bid_after_insert ON bid CASCADE;
DROP TRIGGER IF EXISTS auction_before_update ON auction CASCADE;
DROP TRIGGER IF EXISTS image_before_insert ON image CASCADE;
DROP TRIGGER IF EXISTS attribute_before_insert ON attribute CASCADE;
DROP TRIGGER IF EXISTS auction_start_date_before_ins_up ON auction CASCADE;
DROP TRIGGER IF EXISTS bid_before_check_open ON bid CASCADE;
DROP TRIGGER IF EXISTS anonymize_user_data ON users CASCADE;
DROP TRIGGER IF EXISTS auction_edit_restriction ON auction CASCADE;
DROP TRIGGER IF EXISTS highest_bid ON bid CASCADE;
DROP TRIGGER IF EXISTS deduct_credit_on_bid ON bid CASCADE;
DROP TRIGGER IF EXISTS refund_previous_bidder ON bid CASCADE;
DROP TRIGGER IF EXISTS close_auction_on_end_date ON auction CASCADE;
DROP TRIGGER IF EXISTS transfer_bid_amount_on_close ON auction CASCADE;
DROP TRIGGER IF EXISTS review_after_insert ON review CASCADE;
DROP TRIGGER IF EXISTS review_after_update ON review CASCADE;
DROP TRIGGER IF EXISTS review_after_delete ON review CASCADE;

-- Drop tables
DROP TABLE IF EXISTS auto_bid CASCADE;
DROP TABLE IF EXISTS acquire_report_notification CASCADE;
DROP TABLE IF EXISTS report_notification CASCADE;
DROP TABLE IF EXISTS review_notification CASCADE;
DROP TABLE IF EXISTS auction_notification CASCADE;
DROP TABLE IF EXISTS user_notification CASCADE;
DROP TABLE IF EXISTS control_user CASCADE;
DROP TABLE IF EXISTS report CASCADE;
DROP TABLE IF EXISTS notification CASCADE;
DROP TABLE IF EXISTS review CASCADE;
DROP TABLE IF EXISTS bid CASCADE;
DROP TABLE IF EXISTS manage_auction CASCADE;
DROP TABLE IF EXISTS follows CASCADE;
DROP TABLE IF EXISTS auction CASCADE;
DROP TABLE IF EXISTS attribute CASCADE;
DROP TABLE IF EXISTS image CASCADE;
DROP TABLE IF EXISTS item CASCADE;
DROP TABLE IF EXISTS category CASCADE;
DROP TABLE IF EXISTS administrator CASCADE;
DROP TABLE IF EXISTS users CASCADE;

-- Drop domains
DROP DOMAIN IF EXISTS today_ts CASCADE;

-- Drop types
DROP TYPE IF EXISTS auction_notification_types CASCADE;
DROP TYPE IF EXISTS review_notification_types CASCADE;
DROP TYPE IF EXISTS user_notification_types CASCADE;
DROP TYPE IF EXISTS user_status CASCADE;
DROP TYPE IF EXISTS role_type CASCADE;
DROP TYPE IF EXISTS auction_status CASCADE;
DROP TYPE IF EXISTS report_status CASCADE;
DROP TYPE IF EXISTS state_type CASCADE;

-- =========================
-- Types / Domain / Helpers
-- =========================

CREATE DOMAIN today_ts AS TIMESTAMP WITH TIME ZONE DEFAULT now();

CREATE TYPE auction_notification_types AS ENUM ('BidSurpassed', 'AuctionEndingSoon', 'AuctionEnded', 'AuctionCanceled', 'AuctionPaused', 'AuctionWon', 'AuctionFollowed');

CREATE TYPE review_notification_types AS ENUM ('ReviewUser', 'ReviewAuction');

CREATE TYPE user_notification_types AS ENUM ('UserBlocked', 'UserUnblocked');

CREATE TYPE user_status AS ENUM ('Active', 'Blocked', 'Deleted');

CREATE TYPE role_type AS ENUM ('Moderator', 'SuperAdmin');

CREATE TYPE auction_status AS ENUM ('Open', 'Closed', 'Canceled');

CREATE TYPE report_status AS ENUM ('Pending', 'Resolved', 'Dismissed');

CREATE TYPE state_type AS ENUM ('Bad', 'Good', 'Excellent');

-- =========================
-- Tables
-- =========================

CREATE TABLE users (
  id               BIGINT GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
  name             TEXT NOT NULL,
  password         TEXT NOT NULL,
  email            TEXT NOT NULL UNIQUE,
  username         TEXT NOT NULL UNIQUE,
  picture          TEXT,
  creation_date    today_ts NOT NULL CHECK (creation_date <= now()),
  credit           NUMERIC(20,2) NOT NULL DEFAULT 0 CHECK (credit >= 0),
  rating           NUMERIC(2,1) CHECK (rating >= 0 AND rating <= 5),
  address          TEXT,
  status           user_status NOT NULL DEFAULT 'Active'
);

CREATE TABLE administrator (
  id               BIGINT GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
  name             TEXT NOT NULL,
  password         TEXT NOT NULL,
  email            TEXT NOT NULL UNIQUE,
  username         TEXT NOT NULL UNIQUE,
  picture          TEXT,
  creation_date    today_ts NOT NULL CHECK (creation_date <= now()),
  role             role_type NOT NULL DEFAULT 'Moderator'
);

CREATE TABLE category (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name             TEXT NOT NULL UNIQUE,
  description      TEXT NOT NULL,
  id_administrator BIGINT NOT NULL REFERENCES administrator(id) ON DELETE RESTRICT
);

CREATE TABLE item (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  name             TEXT NOT NULL,
  condition        state_type NOT NULL
);

CREATE TABLE attribute (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  title            TEXT NOT NULL,
  description      TEXT NOT NULL,
  id_item          BIGINT NOT NULL REFERENCES item(id) ON DELETE CASCADE,
  UNIQUE (id_item, title)
);

CREATE TABLE image (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  image_ref        TEXT NOT NULL,
  date             today_ts NOT NULL CHECK (date <= now()),
  id_item          BIGINT NOT NULL REFERENCES item(id) ON DELETE CASCADE
);

CREATE TABLE auction (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  title            TEXT NOT NULL,
  description      TEXT NOT NULL,
  start_date       today_ts NOT NULL DEFAULT now(),
  end_date         today_ts NOT NULL DEFAULT (now() + interval '24 hours'),
  start_price      NUMERIC(20,2) NOT NULL DEFAULT 0 CHECK (start_price >= 0),
  max_price        NUMERIC(20,2) CHECK (max_price >= 0),
  status           auction_status NOT NULL DEFAULT 'Open',
  id_user          BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
  id_item          BIGINT NOT NULL REFERENCES item(id) ON DELETE CASCADE,
  id_category      BIGINT NOT NULL REFERENCES category(id) ON DELETE RESTRICT,
  deleted_at       TIMESTAMP NULL,
  CHECK (end_date > start_date),
  CHECK (max_price IS NULL OR max_price > start_price)
);

CREATE TABLE auto_bid (
  id               BIGINT GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
  max_amount       NUMERIC(20,2) NOT NULL CHECK (max_amount > 0),
  step             NUMERIC(20,2) NOT NULL CHECK (step > 0),
  date             today_ts NOT NULL CHECK (date <= now()),
  id_auction       BIGINT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
  id_user          BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE follows (
  id_user          BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  id_auction       BIGINT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
  PRIMARY KEY (id_user, id_auction)
);

CREATE TABLE manage_auction (
  id_administrator BIGINT NOT NULL REFERENCES administrator(id) ON DELETE CASCADE,
  id_auction       BIGINT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
  PRIMARY KEY (id_administrator, id_auction)
);

CREATE TABLE bid (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  amount           NUMERIC(20,2) NOT NULL CHECK (amount >= 0),
  date             today_ts NOT NULL CHECK (date <= now()),
  id_auction       BIGINT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
  id_user          BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE review (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  title            TEXT NOT NULL,
  comment          TEXT,
  rating           INTEGER NOT NULL CHECK (rating >= 0 AND rating <= 5),
  id_auction       BIGINT REFERENCES auction(id) ON DELETE SET NULL,
  id_sender        BIGINT REFERENCES users(id) ON DELETE SET NULL,
  id_receiver      BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE notification (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  date             today_ts NOT NULL CHECK (date <= now()),
  is_read           BOOLEAN NOT NULL DEFAULT false
);

CREATE TABLE report (
  id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
  reason           TEXT NOT NULL,
  date             today_ts NOT NULL DEFAULT now() CHECK (date <= now()),
  status           report_status NOT NULL DEFAULT 'Pending',
  id_analyser      BIGINT REFERENCES administrator(id) ON DELETE SET NULL,
  id_creator       BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  id_auction       BIGINT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
  UNIQUE (id_creator, id_auction)
);

CREATE TABLE control_user (
  id_administrator BIGINT NOT NULL REFERENCES administrator(id) ON DELETE CASCADE,
  id_user          BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  PRIMARY KEY (id_administrator, id_user)
);

CREATE TABLE auction_notification (
  id_notification  BIGINT PRIMARY KEY REFERENCES notification(id) ON DELETE CASCADE,
  id_auction       BIGINT NOT NULL REFERENCES auction(id) ON DELETE CASCADE,
  id_receiver      BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  type             auction_notification_types NOT NULL
);

CREATE TABLE review_notification (
  id_notification  BIGINT PRIMARY KEY REFERENCES notification(id) ON DELETE CASCADE,
  id_review        BIGINT NOT NULL REFERENCES review(id) ON DELETE CASCADE,
  id_receiver      BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  type             review_notification_types NOT NULL
);

CREATE TABLE user_notification (
  id_notification  BIGINT PRIMARY KEY REFERENCES notification(id) ON DELETE CASCADE,
  id_user          BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  id_actor         BIGINT REFERENCES users(id) ON DELETE SET NULL,
  type             user_notification_types NOT NULL,
  meta             JSONB
);

CREATE TABLE report_notification (
  id_notification  BIGINT PRIMARY KEY REFERENCES notification(id) ON DELETE CASCADE,
  id_report        BIGINT NOT NULL REFERENCES report(id) ON DELETE CASCADE
);

CREATE TABLE acquire_report_notification (
  id_notification  BIGINT NOT NULL REFERENCES report_notification(id_notification) ON DELETE CASCADE,
  id_administrator BIGINT NOT NULL REFERENCES administrator(id) ON DELETE CASCADE,
  PRIMARY KEY (id_notification, id_administrator)
);

CREATE TABLE password_reset_tokens (
    email TEXT NOT NULL UNIQUE,
    token TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- Performance Indexes
-- =========================

CREATE INDEX auction_end_date ON auction USING brin (end_date);
CREATE INDEX bid_auction ON bid USING btree (id_auction);
CREATE INDEX auction_owner ON auction USING btree (id_user);
CREATE INDEX idx_autobid_auction_max ON auto_bid(id_auction, max_amount DESC);

-- =========================
-- Full-text Search Indexes
-- =========================

-- Add a column for storing the tsvector
ALTER TABLE auction 
ADD COLUMN tsvectors TSVECTOR;

-- Create or replace a trigger function to update the tsvector automatically
CREATE OR REPLACE FUNCTION trg_auction_search_update() RETURNS TRIGGER AS $$
DECLARE
  v_user RECORD;
BEGIN
  -- Fetch the auction owner's name and username
  SELECT name, username INTO v_user 
  FROM users 
  WHERE id = NEW.id_user;

  -- Build the weighted tsvector
  NEW.tsvectors := (
    setweight(to_tsvector('english', COALESCE(NEW.title, '')), 'A') ||
    setweight(to_tsvector('english', COALESCE(NEW.description, '')), 'B') ||
    setweight(to_tsvector('english', COALESCE(v_user.name, '')), 'C') ||
    setweight(to_tsvector('english', COALESCE(v_user.username, '')), 'D')
  );

  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Create a trigger to maintain the tsvector
CREATE TRIGGER auction_search_update
BEFORE INSERT OR UPDATE ON auction
FOR EACH ROW
EXECUTE PROCEDURE trg_auction_search_update();

-- Create the GIN index
CREATE INDEX auction_search ON auction USING GIN (tsvectors);

-- =========================
-- Trigger functions & triggers
-- =========================

-- 1) Prevent self-bids; enforce amount bounds; enforce bid time <= auction.end_date.
CREATE OR REPLACE FUNCTION trg_bid_before_insert_or_update()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  auc_owner BIGINT;
  auc_start NUMERIC;
  auc_max NUMERIC;
  auc_end TIMESTAMPTZ;
BEGIN
  -- fetch auction info
  SELECT id_user, start_price, max_price, end_date
    INTO auc_owner, auc_start, auc_max, auc_end
    FROM auction
    WHERE id = NEW.id_auction
    FOR SHARE;

  IF NOT FOUND THEN
    RAISE EXCEPTION 'Auction % not found', NEW.id_auction;
  END IF;

  -- No self-bids
  IF NEW.id_user = auc_owner THEN
    RAISE EXCEPTION 'Cannot bid on your own auction % (self-bid)', NEW.id_auction;
  END IF;

  -- amount >= start_price
  IF NEW.amount < auc_start THEN
    RAISE EXCEPTION 'Bid amount % must be >= auction start_price %', NEW.amount, auc_start;
  END IF;

  -- amount <= max_price if set
  IF auc_max IS NOT NULL AND NEW.amount > auc_max THEN
    RAISE EXCEPTION 'Bid amount % exceeds auction max_price %', NEW.amount, auc_max;
  END IF;

  -- bid after auction end are rejected
  IF NEW.date > auc_end THEN
    RAISE EXCEPTION 'Bid date % is after auction end_date %', NEW.date, auc_end;
  END IF;

  RETURN NEW;
END;
$$;

CREATE TRIGGER bid_before_ins_up
BEFORE INSERT OR UPDATE ON bid
FOR EACH ROW EXECUTE FUNCTION trg_bid_before_insert_or_update();


-- 2) AFTER INSERT on bid: extend auction end_date by 30 minutes if bid in last 15 minutes
CREATE OR REPLACE FUNCTION trg_bid_after_insert()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  auc_end TIMESTAMPTZ;
BEGIN
  SELECT end_date INTO auc_end FROM auction WHERE id = NEW.id_auction FOR UPDATE;

  IF NOT FOUND THEN
    RAISE EXCEPTION 'Auction % not found', NEW.id_auction;
  END IF;

  -- If auction end within 15 minutes from NEW.date, extend by 30 minutes
  IF auc_end - NEW.date <= interval '15 minutes' THEN
    UPDATE auction
      SET end_date = end_date + interval '30 minutes'
    WHERE id = NEW.id_auction;
  END IF;

  RETURN NULL;
END;
$$;

CREATE TRIGGER bid_after_insert
AFTER INSERT ON bid
FOR EACH ROW EXECUTE FUNCTION trg_bid_after_insert();


-- 3) Prevent setting auction.status = 'Canceled' if any bids exist
CREATE OR REPLACE FUNCTION trg_auction_before_update()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  bids_count INTEGER;
  owner_status user_status;
BEGIN
  IF TG_OP = 'UPDATE' THEN
    -- if changing to Canceled
    IF NEW.status = 'Canceled' AND OLD.status IS DISTINCT FROM NEW.status THEN
      SELECT count(*) INTO bids_count FROM bid WHERE id_auction = NEW.id;
      -- allow cancellation if the auction owner has already been marked as 'Deleted'
      SELECT status INTO owner_status FROM users WHERE id = NEW.id_user;
      IF owner_status IS NULL THEN
        owner_status := 'Active';
      END IF;
      IF bids_count > 0 AND owner_status IS DISTINCT FROM 'Deleted' THEN
        RAISE EXCEPTION 'Cannot cancel auction % because it has % bids', NEW.id, bids_count;
      END IF;
    END IF;

    -- ensure end_date > start_date (redundant but safe)
    IF NOT (NEW.end_date > NEW.start_date) THEN
      RAISE EXCEPTION 'Auction end_date (%) must be > start_date (%)', NEW.end_date, NEW.start_date;
    END IF;
  END IF;

  RETURN NEW;
END;
$$;

CREATE TRIGGER auction_before_update
BEFORE UPDATE ON auction
FOR EACH ROW EXECUTE FUNCTION trg_auction_before_update();


-- 4) Items limited to 10 images
CREATE OR REPLACE FUNCTION trg_image_before_insert()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  cnt INTEGER;
BEGIN
  SELECT count(*) INTO cnt FROM image WHERE id_item = NEW.id_item;
  IF cnt >= 10 THEN
    RAISE EXCEPTION 'Item % already has % images (limit 10)', NEW.id_item, cnt;
  END IF;
  RETURN NEW;
END;
$$;

CREATE TRIGGER image_before_insert
BEFORE INSERT ON image
FOR EACH ROW EXECUTE FUNCTION trg_image_before_insert();


-- 5) Items limited to 10 attributes
CREATE OR REPLACE FUNCTION trg_attribute_before_insert()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  cnt INTEGER;
BEGIN
  SELECT count(*) INTO cnt FROM attribute WHERE id_item = NEW.id_item;
  IF cnt >= 10 THEN
    RAISE EXCEPTION 'Item % already has % attributes (limit 10)', NEW.id_item, cnt;
  END IF;
  RETURN NEW;
END;
$$;

CREATE TRIGGER attribute_before_insert
BEFORE INSERT ON attribute
FOR EACH ROW EXECUTE FUNCTION trg_attribute_before_insert();


-- 6) Enforce business rule: when setting auction.start_date ensure it's not in past (if user attempts creation)
CREATE OR REPLACE FUNCTION trg_auction_start_date_check()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
BEGIN
  -- Only enforce the start_date rule if:
  -- 1. Status is 'Open'
  -- 2. start_date is being changed
  -- 3. There are no bids yet
  IF NEW.status = 'Open' AND NEW.start_date <> OLD.start_date THEN
    IF EXISTS (SELECT 1 FROM bid WHERE id_auction = NEW.id) THEN
      RAISE EXCEPTION 'Cannot change start_date: auction already has bids.';
    ELSIF NEW.start_date < now() - interval '1 second' THEN
      RAISE EXCEPTION 'An open auction start_date (%) cannot be in the past.', NEW.start_date;
    END IF;
  END IF;
  RETURN NEW;
END;
$$;

CREATE TRIGGER auction_start_date_before_ins_up
BEFORE INSERT ON auction
FOR EACH ROW EXECUTE FUNCTION trg_auction_start_date_check();


-- 7) Prevent bids on non-Open auctions
CREATE OR REPLACE FUNCTION trg_bid_check_auction_open()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  s auction_status;
BEGIN
  SELECT status INTO s FROM auction WHERE id = NEW.id_auction;
  IF s IS NULL THEN
    RAISE EXCEPTION 'Auction % not found', NEW.id_auction;
  END IF;
  IF s <> 'Open' THEN
    RAISE EXCEPTION 'Cannot place bid on auction % with status %', NEW.id_auction, s;
  END IF;
  RETURN NEW;
END;
$$;

CREATE TRIGGER bid_before_check_open
BEFORE INSERT OR UPDATE ON bid
FOR EACH ROW EXECUTE FUNCTION trg_bid_check_auction_open();


-- 8) Upon account deletion, shared user data is kept but made anonymous
CREATE OR REPLACE FUNCTION trg_anonymize_user_data()
RETURNS TRIGGER AS $$
DECLARE
  auc RECORD;
  v_winner_id BIGINT;
  v_bid_amount NUMERIC(20,2);
BEGIN
  -- anonymize the user row (mark as Deleted) 
  UPDATE users
  SET name = '[deleted]',
      email = CONCAT('deleted_user_', OLD.id, '@example.com'),
      username = CONCAT('deleted_user_', OLD.id),
      picture = NULL,      
      address = NULL,
      status = 'Deleted'
  WHERE id = OLD.id;

  -- For each Open auction owned by this user: refund the current highest bidder (if any) and close the auction.
  FOR auc IN SELECT id FROM auction WHERE id_user = OLD.id AND status = 'Open' FOR UPDATE LOOP
    -- get highest bid for this auction
    SELECT b.id_user, b.amount
    INTO v_winner_id, v_bid_amount
    FROM bid b
    WHERE b.id_auction = auc.id
    ORDER BY b.amount DESC, b.date ASC
    LIMIT 1;

    -- refund the highest bidder if present
    IF v_winner_id IS NOT NULL THEN
      UPDATE users
      SET credit = credit + v_bid_amount
      WHERE id = v_winner_id;
    END IF;

    -- mark auction as Canceled (no winner) and avoid any transfer-to-owner
    UPDATE auction
    SET status = 'Canceled'
    WHERE id = auc.id;
  END LOOP;

  -- For each open auction where the deleted user is the highest bidder (but not the owner)
  FOR auc IN
    SELECT a.id
    FROM auction a
    JOIN bid b ON b.id_auction = a.id
    WHERE a.status = 'Open'
      AND a.id_user <> OLD.id
      AND b.id_user = OLD.id
      AND b.amount = (
        SELECT MAX(amount) FROM bid WHERE id_auction = a.id
      )
    FOR UPDATE
  LOOP
    -- Refund the deleted user
    SELECT amount INTO v_bid_amount
    FROM bid
    WHERE id_auction = auc.id AND id_user = OLD.id
    ORDER BY amount DESC, date ASC
    LIMIT 1;

    IF v_bid_amount IS NOT NULL THEN
      UPDATE users SET credit = credit + v_bid_amount WHERE id = OLD.id;
    END IF;

    -- Deduct credit from the new highest (non-deleted) bidder, if any
    SELECT b.id_user, b.amount INTO v_winner_id, v_bid_amount
    FROM bid b
    JOIN users u ON u.id = b.id_user
    WHERE b.id_auction = auc.id AND u.status <> 'Deleted'
    ORDER BY b.amount DESC, b.date ASC
    LIMIT 1;

    IF v_winner_id IS NOT NULL THEN
      UPDATE users SET credit = credit - v_bid_amount WHERE id = v_winner_id;
    END IF;
  END LOOP;

  -- Returning NULL cancels the DELETE; the row remains anonymized.
  RETURN NULL;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS anonymize_user_data ON users;

CREATE TRIGGER anonymize_user_data
BEFORE DELETE ON users
FOR EACH ROW EXECUTE FUNCTION trg_anonymize_user_data();


-- 9) Upon account deletion, shared admin data is kept but made anonymous
CREATE OR REPLACE FUNCTION trg_anonymize_admin_data()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE administrator
    SET name = '[deleted]',
        email = CONCAT('deleted_admin_', email, '@example.com'),
        username = CONCAT('deleted_admin_', username),
        picture = NULL,
        role = 'Former'  
    WHERE id = OLD.id;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER anonymize_admin_data
AFTER DELETE ON administrator
FOR EACH ROW
EXECUTE FUNCTION trg_anonymize_admin_data();


-- 10) Prevent owner edits after auction deadline
CREATE OR REPLACE FUNCTION trg_owner_edit_restriction()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
  auc_end TIMESTAMPTZ;
BEGIN
  SELECT end_date INTO auc_end FROM auction WHERE id = OLD.id;
  IF now() > auc_end THEN
    RAISE EXCEPTION 'Auction % cannot be modified or deleted after its deadline (%).', OLD.id, auc_end;
  END IF;
  RETURN NEW;
END;
$$;

CREATE TRIGGER auction_edit_restriction
BEFORE UPDATE OR DELETE ON auction
FOR EACH ROW EXECUTE FUNCTION trg_owner_edit_restriction();


-- 11) A user cannot bid if their bid is already the highest
CREATE OR REPLACE FUNCTION trg_prevent_duplicate_highest_bid()
RETURNS TRIGGER AS $$
DECLARE
    top_bidder INT;
    auction_max_price NUMERIC;
BEGIN
    SELECT id_user INTO top_bidder
    FROM bid
    WHERE id_auction = NEW.id_auction
    ORDER BY amount DESC, date ASC
    LIMIT 1;

    SELECT max_price INTO auction_max_price
    FROM auction
    WHERE id = NEW.id_auction;

    IF top_bidder = NEW.id_user AND (auction_max_price IS NULL OR NEW.amount < auction_max_price) THEN
        RAISE EXCEPTION 'User already has the highest bid';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER highest_bid
BEFORE INSERT ON bid
FOR EACH ROW EXECUTE FUNCTION trg_prevent_duplicate_highest_bid();


-- 12) Take credit from bidder
CREATE OR REPLACE FUNCTION trg_deduct_credit_on_bid()
RETURNS TRIGGER AS $$
DECLARE
    current_credit NUMERIC;
    previous_bid NUMERIC := 0;
BEGIN
    -- get user's current credit
    SELECT credit INTO current_credit
    FROM users
    WHERE id = NEW.id_user 
    FOR UPDATE;

    IF current_credit IS NULL THEN
        RAISE EXCEPTION 'User % not found', NEW.id_user; 
    END IF;

    -- Check if user already has a bid on this auction/item
    SELECT amount INTO previous_bid
    FROM bid
    WHERE id_user = NEW.id_user AND id_auction = NEW.id_auction;

    -- Calculate the required credit deduction
    UPDATE users
    SET credit = credit - NEW.amount
    WHERE id = NEW.id_user;
    
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER deduct_credit_on_bid 
BEFORE INSERT OR UPDATE ON bid 
FOR EACH ROW EXECUTE FUNCTION trg_deduct_credit_on_bid();


-- 13) Refund the previous highest bidder for same auction
CREATE OR REPLACE FUNCTION trg_refund_previous_bidder()    
RETURNS TRIGGER AS $$
DECLARE
    prev_bid RECORD;
BEGIN
    -- Find the previous highest bidder (before this new bid)
    SELECT id, id_user, amount
    INTO prev_bid
    FROM bid
    WHERE id_auction = NEW.id_auction
      AND id <> NEW.id
    ORDER BY amount DESC, date ASC
    LIMIT 1;

    -- If there was a previous highest bid, refund it
    IF prev_bid.id_user IS NOT NULL THEN
        UPDATE users
        SET credit = credit + prev_bid.amount
        WHERE id = prev_bid.id_user;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER refund_previous_bidder
AFTER INSERT ON bid
FOR EACH ROW
EXECUTE FUNCTION trg_refund_previous_bidder();


-- 14) Close auctions when their end_date is reached
CREATE OR REPLACE FUNCTION trg_close_auction_on_end_date()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE auction
    SET status = 'Closed'
    WHERE id = NEW.id;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER close_auction_on_end_date
AFTER UPDATE ON auction
FOR EACH ROW
WHEN (NEW.end_date <= CURRENT_TIMESTAMP AND NEW.status = 'Open')
EXECUTE FUNCTION trg_close_auction_on_end_date();

-- 15) Bid amount is transferred from the winner's credit to the auction owner’s credit
CREATE OR REPLACE FUNCTION trg_transfer_bid_amount_on_close()
RETURNS TRIGGER AS $$
DECLARE
  v_winner_id BIGINT;
  v_bid_amount NUMERIC(20,2);
  owner_status user_status;
BEGIN
  -- Get the winner (highest bid)
    -- Select highest bid whose bidder is not Deleted
    SELECT b.id_user, b.amount
    INTO v_winner_id, v_bid_amount
    FROM bid b
    JOIN users u ON u.id = b.id_user
    WHERE b.id_auction = NEW.id
      AND (u.status IS NULL OR u.status <> 'Deleted')
    ORDER BY b.amount DESC, b.date ASC
    LIMIT 1;

  -- Transfer amount to auction owner only if owner is not Deleted
  IF v_winner_id IS NOT NULL THEN
    SELECT status INTO owner_status FROM users WHERE id = NEW.id_user;
    IF owner_status IS NULL THEN
      owner_status := 'Active';
    END IF;

    IF owner_status IS DISTINCT FROM 'Deleted' THEN
      UPDATE users
      SET credit = credit + v_bid_amount
      WHERE id = NEW.id_user;
    END IF;
  END IF;

  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER transfer_bid_amount_on_close
AFTER UPDATE ON auction
FOR EACH ROW
WHEN (NEW.status = 'Closed' AND OLD.status <> 'Closed')
EXECUTE FUNCTION trg_transfer_bid_amount_on_close();


CREATE OR REPLACE FUNCTION trg_notify_auction_owner_on_bid()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
    owner_id BIGINT;
    notif_id BIGINT;
BEGIN
    -- Get auction owner
    SELECT id_user INTO owner_id FROM auction WHERE id = NEW.id_auction;

    -- Only notify if the bidder is not the owner
    IF NEW.id_user <> owner_id THEN
        -- Create notification
        INSERT INTO notification (date, is_read) VALUES (now(), false) RETURNING id INTO notif_id;

        -- Create auction_notification for owner
        INSERT INTO auction_notification (id_notification, id_auction, id_receiver, type)
        VALUES (notif_id, NEW.id_auction, owner_id, 'BidSurpassed');
    END IF;

    RETURN NEW;
END;
$$;


CREATE TRIGGER notify_auction_owner_on_bid
AFTER INSERT ON bid
FOR EACH ROW EXECUTE FUNCTION trg_notify_auction_owner_on_bid();


CREATE OR REPLACE FUNCTION trg_notify_owner_on_follow()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
    owner_id BIGINT;
    notif_id BIGINT;
    follower_id BIGINT;
BEGIN
    SELECT id_user INTO owner_id FROM auction WHERE id = NEW.id_auction;
    follower_id := NEW.id_user;

    IF owner_id IS NOT NULL AND follower_id IS DISTINCT FROM owner_id THEN
        INSERT INTO notification (date, is_read) VALUES (now(), false) RETURNING id INTO notif_id;

        -- Only create auction_notification, not user_notification
        INSERT INTO auction_notification (id_notification, id_auction, id_receiver, type)
        VALUES (notif_id, NEW.id_auction, owner_id, 'AuctionFollowed');
    END IF;

    RETURN NEW;
END;
$$;

CREATE TRIGGER notify_owner_on_follow
AFTER INSERT ON follows
FOR EACH ROW EXECUTE FUNCTION trg_notify_owner_on_follow();


-- Notify user when their status is changed to Blocked
CREATE OR REPLACE FUNCTION trg_notify_user_block_on_status_update()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
    notif_id BIGINT;
BEGIN
    IF NEW.status = 'Blocked' AND (OLD.status IS DISTINCT FROM NEW.status) THEN
        INSERT INTO notification (date, is_read) VALUES (now(), false) RETURNING id INTO notif_id;

        INSERT INTO user_notification (id_notification, id_user, id_actor, type, meta)
        VALUES (notif_id, NEW.id, NULL, 'UserBlocked', to_jsonb(json_build_object('previous_status', OLD.status)));
    END IF;

    RETURN NEW;
END;
$$;

CREATE TRIGGER notify_user_block_on_update
AFTER UPDATE ON users
FOR EACH ROW EXECUTE FUNCTION trg_notify_user_block_on_status_update();
-- 16) Update user rating by review edit
CREATE OR REPLACE FUNCTION trg_update_user_rating()
RETURNS TRIGGER AS $$
DECLARE
    new_rating NUMERIC(2,1);
BEGIN
    -- Recalculate
    SELECT ROUND(AVG(r.rating)::NUMERIC, 1)
    INTO new_rating
    FROM review r
    WHERE r.id_receiver = COALESCE(NEW.id_receiver, OLD.id_receiver);

    -- Update
    UPDATE users
    SET rating = new_rating
    WHERE id = COALESCE(NEW.id_receiver, OLD.id_receiver);

    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE OR REPLACE FUNCTION trg_notify_user_unblock_on_status_update()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
    notif_id BIGINT;
BEGIN
    IF NEW.status = 'Active' AND OLD.status = 'Blocked' THEN
        INSERT INTO notification (date, is_read) VALUES (now(), false) RETURNING id INTO notif_id;

        INSERT INTO user_notification (id_notification, id_user, id_actor, type, meta)
        VALUES (notif_id, NEW.id, NULL, 'UserUnblocked', to_jsonb(json_build_object('previous_status', OLD.status)));
    END IF;

    RETURN NEW;
END;
$$;

CREATE TRIGGER notify_user_unblock_on_update
AFTER UPDATE ON users
FOR EACH ROW EXECUTE FUNCTION trg_notify_user_unblock_on_status_update();

CREATE TRIGGER review_after_insert
AFTER INSERT ON review
FOR EACH ROW
EXECUTE FUNCTION trg_update_user_rating();

CREATE TRIGGER review_after_update
AFTER UPDATE ON review
FOR EACH ROW
EXECUTE FUNCTION trg_update_user_rating();

CREATE TRIGGER review_after_delete
AFTER DELETE ON review
FOR EACH ROW
EXECUTE FUNCTION trg_update_user_rating();


-- =========================
-- DATA POPULATION
-- =========================

INSERT INTO users (name, password, email, username, picture, creation_date, credit, rating, address, status) VALUES
('Alice Silva', '$2y$12$r/zQy0Au8od2jeWBL2mHf.f2YgibGT8ZN.BXrVPe2kGAf592p4omy', 'alice.silva@example.com', 'alice.silva', 'cat.jpg', now(), 1500, 4.5, 'Rua das Flores, 123, Lisboa', 'Active'), --pass1
('Bruno Costa', '$2y$12$ZEUILRgbGMXxD9fcBzQwuO/NPgdT4LxQii4uHQXQuI.MEP4PrkmLS', 'bruno.costa@example.com', 'bruno.costa', 'camelo.jpg', now(), 1200, 4.0, 'Av. da Liberdade, 45, Lisboa', 'Active'),
('Carla Pereira', '$2y$12$2G5C0j34467rlj8U.IRHueEYWaPqeszhNZun1vPkrTg0BtFZ0nxtS', 'carla.pereira@example.com', 'carla.pereira', 'bunny.webp', now(), 1300, 3.8, 'Rua do Carmo, 89, Porto', 'Active'),
('Diogo Fernandes', '$2y$12$PJeQScdcs5d0WLAI1yhkLOpu/nvanDVkgSCpRyEMRZU.kMEs8jVRK', 'diogo.fernandes@example.com', 'diogo.fernandes', 'dolphin.avif', now(), 1400, 4.2, 'Rua 5 de Outubro, 200, Faro', 'Active'),
('Elisa Marques', '$2y$12$y72wdMVolKhUQ07Haehwsud/AW8AOuPlHDR6dKK4XZQ2mAIfbEdhe', 'elisa.marques@example.com', 'elisa.marques', 'dog.webp', now(), 1100, 3.9, 'Travessa da Alegria, 17, Coimbra', 'Active'),
('Felipe Rodrigues', '$2y$12$AgGrTivLWtqNus/.DE/IU.ZQfeBHDSeR7z6FIyW.LGOtu/iM7Cz.6', 'felipe.rodrigues@example.com', 'felipe.rodrigues', 'parrot.webp', now(), 1250, 4.1, 'Av. Central, 77, Braga', 'Active'),
('Gabriela Santos', '$2y$12$TipYWRNzIKBfZkAeDSyjYeIq58wZ6S9VOTyYvfGH2c4QjkN/63Ca2', 'gabriela.santos@example.com', 'gabriela.santos', 'giraffe.webp', now(), 1350, 4.4, 'Rua Nova, 33, Lisboa', 'Active'),
('Henrique Lopes', '$2y$12$vYOppqvV8BhIeKYZGAy9VOEWCGn4MDFDsxM.bJWlwZ3mPzz5oQRzS', 'henrique.lopes@example.com', 'henrique.lopes', 'zebra.webp', now(), 1450, 4.0, 'Rua do Comércio, 12, Porto', 'Active'),
('Isabel Almeida', '$2y$12$4pYvTllvoerqon7XS1HSsODlN7SxE4plkcXOp8Y6YA.ry8kY6WACK', 'isabel.almeida@example.com', 'isabel.almeida', 'fox.jpg', now(), 1300, 3.7, 'Rua dos Andradas, 56, Porto', 'Active'),
('João Martins', '$2y$12$QdElIWVr44An7az38m2dJuttey8c4d4If3YWLeCmw5RTbHs.aQhIS', 'joao.martins@example.com', 'joao.martins', 'duck.jpg', now(), 1500, 4.6, 'Av. Infante, 21, Faro', 'Active');


INSERT INTO administrator (name, password, email, username, picture, creation_date, role) VALUES
('Ana Carvalho', '$2y$12$1/8YiEfMZTd7fud4FzQFq.thGinjnB6hTZg87zy6pPsdhUiib/lF.', 'ana.carvalho@example.com', 'ana.carvalho', 'lion.jpg', now(), 'SuperAdmin'), --admin1
('Bruno Nunes', '$2y$12$TSHeoRTtsYVva2pp1vcwB.BoTPT/AtqZurAqoM3ZPdRCDf5cDaV7.', 'bruno.nunes@example.com', 'bruno.nunes', 'tiger.jpg', now(), 'Moderator'),
('Carla Ribeiro', '$2y$12$hLtOsk5M4yBoI85TaNHJBO7Srm/VqoMIXpdOLG/PMLTzo/Dvgunui', 'carla.ribeiro@example.com', 'carla.ribeiro', 'panther.jpeg', now(), 'Moderator');



INSERT INTO category (name, description, id_administrator) VALUES
('Electronics', 'All kinds of electronic devices', 1),
('Books', 'Books of all genres', 2),
('Furniture', 'Home and office furniture', 3),
('Clothing', 'Men and women clothing', 1),
('Toys', 'Toys and games for children', 1),
('Sports', 'Sporting goods and equipment', 2),
('Music', 'Instruments and music accessories', 2),
('Art', 'Paintings, sculptures and art pieces', 3),
('Automotive', 'Cars, motorcycles, and accessories', 3),
('Health', 'Health and personal care items', 3);


INSERT INTO item (name, condition) VALUES
('iPhone 12', 'Good'),
('MacBook Pro', 'Good'),
('Vintage Chair', 'Good'),
('T-shirt AC/DC', 'Excellent'),
('Lego Star Wars Set', 'Excellent'),
('Football Euro 2016', 'Good'),
('Electric Guitar', 'Excellent'),
('Pissaro Oil Painting', 'Good'),
('Car Tire', 'Good'),
('LOTR Book Trilogy Set', 'Excellent'),
('Smart Watch', 'Excellent'),
('Designer Lamp', 'Good'), 
('Os Maias Book', 'Good'),
('Van Gogh Painting', 'Excellent'),
('Queen Vinyl Record', 'Good'),
('Queen Elizabeth Hat', 'Excellent'),
('Rafael Nadal Tennis Racket', 'Good');



INSERT INTO attribute (title, description, id_item) VALUES
('Color', 'Blue', 1),
('Storage', '256GB', 1),
('RAM', '16GB', 2),
('Screen Size', '13 inch', 2),
('Material', 'Oak', 3),
('Size', 'M', 4),
('Pieces', '7541 pcs', 5),
('Year', 'From 1954', 6),
('Strings', '6 strings', 7),
('Medium', 'Canvas', 8),
('Type', 'All-season', 9),
('Author', 'J.R.R. Tolkien', 10),
('Brand', 'Samsung', 11),
('Style', 'Mosaic', 12),
('Edition', '1st Edition', 13),
('Artist', 'Vincent van Gogh', 14),
('Dated', '1876', 14),
('Format', 'Vinyl Record', 15),
('Signed', 'Yes', 15),
('Launched', '1973', 15),
('Color', 'Blue, Pink', 16),
('Occasion', '1932 Anual London Ball', 16),
('Brand', 'Babolat', 17),
('Tension', '24-26 lbs', 17),
('Grip Size', '4 3/8', 17),
('Weight', '300g', 17),
('Balance', '320mm', 17),
('Authenticated', 'Yes', 17);


INSERT INTO image (image_ref, date, id_item) VALUES
('iphone12.jpeg', now(), 1),
('macbook1.webp', now(), 2),
('chair.webp', now(), 3),
('tshirt.jpg', now(), 4),
('lego.jpeg', now(), 5),
('lego1.webp', now(), 5),
('football.jpg', now(), 6),
('guitar.jpeg', now(), 7),
('painting.jpg', now(), 8),
('painting2.webp', now(), 8),
('tiref1.jpeg', now(), 9),
('lotr.jpg', now(), 10),
('smartwatch.jpg', now(), 11),
('lamp.jpg', now(), 12),
('maias.JPG', now(), 13),
('vangogh.jpg', now(), 14),
('queen.webp', now(), 15),
('queenhat.jpg', now(), 16),
('nadal.jpeg', now(), 17),
('nadal2.png', now(), 17),
('nadal3.png', now(), 17);



INSERT INTO auction (title, description, start_date, end_date, start_price, max_price, status, id_user, id_item, id_category) VALUES
('iPhone 12 Auction', 'Iphone was used with care for 2 years, well preserved and totally functional!', now(), now() + interval '10 days', 700, 1000, 'Open', 1, 1, 1),
('MacBook Pro Auction', 'MacBook Pro 2021', now(), now() + interval '25 days', 1200, 2000, 'Open', 2, 2, 1),
('Vintage Chair Auction', 'Chair from the 1800s', now(), now() + interval '12 day', 150, 300, 'Open', 3, 3, 3),
('AC/DC T-shirt Auction', 'Super rare tshirt from the Black Ice Tour', now(), now() + interval '26 days', 20, 50, 'Open', 4, 4, 4),
('Lego Star Wars Auction', 'The most expensive and discontinued set there is from the lego start wars world: the Millenium Falcon! All pieces included, like new.', now(), now() + interval '5 days', 50, 150, 'Open', 5, 5, 5),
('Football Euro 2016', 'Official football from Euro 2016, when Portugal was champion!', now(), now() + interval '46 days', 25, 60, 'Open', 6, 6, 6),
('Stevie Ray Vaughan electric guitar', 'Electric guitar', now(), now() + interval '28 days', 100, 300, 'Open', 7, 7, 7),
('Pissaro Oil Painting', 'The Busy Street by Camille Pissaro signed. From the 20th century and in super good condition, frame included.', now(), now() + interval '116 days', 5000, 10000, 'Open', 8, 8, 8),
('Red Bull Racing Sebastian Vettel Tire', 'Original wheel and tire that was fitted to Sebastian Vettels Red Bull Racing on the F1 Worldchampionship!.', now(), now() + interval '13 days', 50, 200, 'Open', 9, 9, 9),
('Lord of the Rings Trilogy Books', '1st edition set of books from the most iconic fantasy story of all time. The price includes the 3 books in excellent condition.', now(), now() + interval '98 days', 10000, 50000, 'Open', 10, 10, 2),
('Smart Watch Auction', 'Samsung Galaxy Watch', now() - interval '15 days', now() - interval '5 days', 60, 200, 'Closed', 5, 11, 1),
('Designer Lamp', 'Unique mosaic lamp with nature theme', now() - interval '15 days', now() - interval '3 days', 300, 600, 'Closed', 1, 12, 3),
('Os Maias Book', 'Os Maias by Eça de Queirós, 1st edition', now() - interval '30 days', now() + interval '10 days', 100, 1000, 'Open', 2, 13, 2),
('Les Canots Amarrés by Van Gogh', 'Painting by Vincent van Gogh not seen for 30 years. Part of a trio of landscapes, it was completed shortly before the artist descent into mental illness. ', now() - interval '20 days', now() + interval '12 days', 3000, 10000, 'Open', 3, 14, 8),
('Queen Vinyl Record', 'Queen II Vinyl Record, signed by the band members', now() - interval '25 days', now() + interval '25 days', 500, 900, 'Open', 4, 15, 7),
('Queen Elizabeth Hat', 'Said to be worn by the queen on the 1932 Anual Ball in London', now() - interval '18 days', now() + interval '31 days', 2500, 20000, 'Open', 5, 16, 4),
('Rafael Nadal Tennis Racket Auction', 'Tennis racket used by Rafael Nadal himself during the 2020 French Open.', now() - interval '20 days', now() + interval '60 days', 800, 50000, 'Open', 6, 17, 6);


INSERT INTO follows (id_user, id_auction) VALUES
(1, 2),
(2, 1),
(3, 5),
(4, 3),
(5, 1),
(6, 7),
(7, 6),
(8, 8),
(9, 4),
(10, 9);



INSERT INTO bid (amount, date, id_auction, id_user) VALUES
(710, now() - interval '9 days', 1, 2),
(720, now() - interval '8 days', 1, 3),
(1250, now() - interval '24 days', 2, 1),
(1275, now() - interval '23 days', 2, 4),
(155, now() - interval '11 days', 3, 2),
(160, now() - interval '10 days', 3, 5),
(22, now() - interval '25 days', 4, 1),
(25, now() - interval '24 days', 4, 6),
(55, now() - interval '4 days', 5, 3),
(60, now() - interval '3 days', 5, 1),
(500, now() - interval '15 days', 15, 5),
(550, now() - interval '10 days', 15, 6),
(600, now() - interval '5 days', 15, 7),
(101, now() - interval '12 days', 13, 3),
(150, now() - interval '8 days', 13, 8);

-- NEEDED TO DISABLE TRIGGER TO ADD PAST BIDS
ALTER TABLE bid DISABLE TRIGGER bid_before_check_open;

-- Insert historical bids
INSERT INTO bid (amount, date, id_auction, id_user) VALUES
(150, now() - interval '10 days', 11, 1), 
(120, now() - interval '20 days', 11, 2),
(350, now() - interval '4 days', 12, 3), 
(340, now() - interval '5 days', 12, 4);


-- ENABLE IT AGAIN
ALTER TABLE bid ENABLE TRIGGER bid_before_check_open;



INSERT INTO review (title, comment, rating, id_auction, id_sender, id_receiver) VALUES
('Great Communication', 'Item as described, quick shipment.', 5, 11, 1, 5),     
('Beautiful item', 'The lamp arrived perfectly protected.', 5, 12, 3, 1); 


-- RATING WAS NOT ACCORDING TO REVIEWS...
UPDATE users u
SET rating = (
    SELECT COALESCE(AVG(r.rating), 0) 
    FROM review r 
    WHERE r.id_receiver = u.id
);

INSERT INTO report (reason, id_creator, id_auction, status)
VALUES
('Suspicious bidding activity detected.', 1, 3, 'Pending');

INSERT INTO report (reason, id_creator, id_auction, status, id_analyser)
VALUES
('Auction description is misleading.', 2, 4, 'Resolved', 1),
('Seller is not responding after payment.', 3, 1, 'Dismissed', 2);