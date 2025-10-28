/*
  # Create tickets table

  1. New Tables
    - `tickets`
      - `id` (uuid, primary key, auto-generated)
      - `title` (text) - The ticket title
      - `description` (text) - The ticket description
      - `status` (text) - Ticket status (open, in_progress, closed)
      - `priority` (text) - Ticket priority (low, medium, high)
      - `user_id` (uuid) - Reference to the user who created the ticket
      - `created_at` (timestamptz) - Timestamp when ticket was created
      - `updated_at` (timestamptz) - Timestamp when ticket was last updated

  2. Security
    - Enable Row Level Security (RLS) on `tickets` table
    - Add policy for authenticated users to read their own tickets
    - Add policy for authenticated users to create tickets
    - Add policy for authenticated users to update their own tickets
    - Add policy for authenticated users to delete their own tickets
*/

-- Create tickets table
CREATE TABLE IF NOT EXISTS tickets (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  title text NOT NULL,
  description text NOT NULL,
  status text NOT NULL DEFAULT 'open',
  priority text NOT NULL DEFAULT 'medium',
  user_id uuid NOT NULL REFERENCES auth.users(id) ON DELETE CASCADE,
  created_at timestamptz DEFAULT now(),
  updated_at timestamptz DEFAULT now()
);

-- Enable RLS
ALTER TABLE tickets ENABLE ROW LEVEL SECURITY;

-- Policies
CREATE POLICY "Users can view own tickets"
  ON tickets
  FOR SELECT
  TO authenticated
  USING (auth.uid() = user_id);

CREATE POLICY "Users can create tickets"
  ON tickets
  FOR INSERT
  TO authenticated
  WITH CHECK (auth.uid() = user_id);

CREATE POLICY "Users can update own tickets"
  ON tickets
  FOR UPDATE
  TO authenticated
  USING (auth.uid() = user_id)
  WITH CHECK (auth.uid() = user_id);

CREATE POLICY "Users can delete own tickets"
  ON tickets
  FOR DELETE
  TO authenticated
  USING (auth.uid() = user_id);

-- Create index on user_id for better query performance
CREATE INDEX IF NOT EXISTS idx_tickets_user_id ON tickets(user_id);

-- Create index on status for filtering
CREATE INDEX IF NOT EXISTS idx_tickets_status ON tickets(status);

-- Create trigger to update updated_at
CREATE OR REPLACE FUNCTION update_updated_at()
RETURNS TRIGGER AS $$
BEGIN
  NEW.updated_at = now();
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER set_updated_at
  BEFORE UPDATE ON tickets
  FOR EACH ROW
  EXECUTE FUNCTION update_updated_at();
